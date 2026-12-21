<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'client_id',
        'description',
        'deadline',
        'hour_estimate',
    ];

    protected $appends = ['hours_consumption'];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function time_entries(): HasMany
    {
        return $this->hasMany(TimeEntry::class, 'project_id', 'id');
    }

    /**
     * Uses the loaded relation when there is one, so that lists can eager load it.
     */
    public function trackedMinutes(): int
    {
        return $this->time_entries->whereNotNull('end')->sum(fn (TimeEntry $entry) => $entry->minutes());
    }

    public function hours_consumption(): float
    {
        if (is_null($this->hour_estimate) || $this->hour_estimate == 0) {
            return 0;
        }

        return ($this->trackedMinutes() / 60 / $this->hour_estimate) * 100;
    }

    /**
     * "Reste 27 h sur 150 h" or "6 h de trop, 56 h saisies pour 50 h".
     */
    public function budgetSummary(): string
    {
        $tracked = $this->trackedMinutes() / 60;
        $estimate = (float) $this->hour_estimate;

        return $tracked > $estimate
            ? __('ui.budget_over', ['over' => $this->round($tracked - $estimate), 'tracked' => $this->round($tracked), 'estimate' => $this->round($estimate)])
            : __('ui.budget_left', ['left' => $this->round($estimate - $tracked), 'estimate' => $this->round($estimate)]);
    }

    private function round(float $hours): string
    {
        return rtrim(rtrim(number_format($hours, 1, '.', ''), '0'), '.');
    }

    public function getHoursConsumptionAttribute(): float
    {
        return $this->hours_consumption();
    }
}
