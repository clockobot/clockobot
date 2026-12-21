<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'start',
        'end',
        'client_id',
        'project_id',
        'user_id',
        'work_type_id',
        'description',
        'link',
        'billable',
    ];

    protected $appends = ['hourly_duration'];

    protected function casts(): array
    {
        return [
            'start' => 'datetime',
            'end' => 'datetime',
            'billable' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function work_type(): BelongsTo
    {
        return $this->belongsTo(WorkType::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Entries that are done and complete, the only ones that count in totals.
     */
    public function scopeFinished(Builder $query): void
    {
        $query->whereNotNull(['client_id', 'project_id', 'work_type_id', 'end']);
    }

    /**
     * Admins see everybody's entries, other users their own.
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->when(! $user->is_admin, fn (Builder $query) => $query->where('user_id', $user->id));
    }

    /**
     * Length in minutes, up to now when the timer is still running.
     */
    public function minutes(): int
    {
        return (int) floor($this->start->diffInMinutes($this->end ?? now(), true));
    }

    /**
     * Minutes of a set of entries, in total and split by billable.
     *
     * @param  iterable<TimeEntry>  $entries
     * @return object{total: int, billable: int, free: int}
     */
    public static function split(iterable $entries): object
    {
        $entries = collect($entries);
        $total = $entries->sum(fn (TimeEntry $entry) => $entry->minutes());
        $billable = $entries->where('billable', true)->sum(fn (TimeEntry $entry) => $entry->minutes());

        return (object) ['total' => $total, 'billable' => $billable, 'free' => $total - $billable];
    }

    /**
     * A time entry can be changed by its owner or by an admin.
     */
    public function canBeManagedBy(?User $user): bool
    {
        return $user !== null && ($user->is_admin || $this->user_id === $user->id);
    }

    public function calculateDurationInDecimal(): float|int
    {
        // start and end are already Carbon instances from casts
        $minutes = $this->start->diffInMinutes($this->end);

        // Convert minutes to decimal format (e.g., 2 hours and 30 minutes becomes 2.5 hours)
        return $minutes / 60;
    }

    public function getHourlyDurationAttribute(): string
    {
        return $this->calculateDurationInHours();
    }

    public function calculateDurationInHours(): string
    {
        // start and end are already Carbon instances from casts
        $minutes = $this->start->diffInMinutes($this->end);

        // Convert minutes to hours and minutes format (e.g., 2 hours and 30 minutes becomes "02:30")
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return sprintf('%02d:%02d', $hours, $remainingMinutes);
    }
}
