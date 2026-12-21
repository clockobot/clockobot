<?php

namespace App\Livewire\Concerns;

use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

/**
 * The fields shared by the three dialogs that create, edit and stop an entry.
 */
trait HasTimeEntryForm
{
    public string $date = '';

    public string $start_time = '';

    public string $end_time = '';

    /** Days between start and end, for entries that run past midnight. */
    public int $days = 0;

    public $project_id = null;

    public $work_type_id = null;

    public $user_id = null;

    public ?string $description = null;

    public ?string $link = null;

    public bool $billable = true;

    public function rules(): array
    {
        return [
            'date' => 'required|date_format:Y-m-d',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|different:start_time',
            'project_id' => 'required|integer|exists:projects,id',
            'work_type_id' => 'required|integer|exists:work_types,id',
            'user_id' => 'nullable|integer|exists:users,id',
            'description' => 'nullable|string',
            'link' => 'nullable|url:http,https',
            'billable' => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'date.*' => __('validation.start_date_required'),
            'start_time.*' => __('validation.start_time_required'),
            'end_time.different' => __('ui.end_after_start'),
            'end_time.*' => __('validation.end_time_required'),
            'project_id.*' => __('validation.project_id_required'),
            'work_type_id.*' => __('validation.work_type_id_required'),
            'link.url' => __('validation.link_url'),
        ];
    }

    /**
     * An end before the start means the next day.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['start_time', 'end_time'], true)) {
            $this->days = $this->end_time !== '' && $this->end_time < $this->start_time ? 1 : 0;
        }
    }

    #[Computed]
    public function projects(): Collection
    {
        return Project::with('client:id,name')->orderBy('title')->get(['id', 'title', 'client_id']);
    }

    #[Computed]
    public function workTypes(): Collection
    {
        return WorkType::orderBy('title')->get(['id', 'title']);
    }

    #[Computed]
    public function users(): Collection
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function duration(): ?string
    {
        [$start, $end] = $this->range();

        return $start && $end ? format_minutes($start->diffInMinutes($end)) : null;
    }

    protected function fillFrom(TimeEntry $entry): void
    {
        $end = $entry->end ?? now();

        $this->date = $entry->start->toDateString();
        $this->start_time = $entry->start->format('H:i');
        $this->end_time = $end->format('H:i');
        $this->days = (int) $entry->start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay());
        $this->project_id = $entry->project_id;
        $this->work_type_id = $entry->work_type_id;
        $this->user_id = $entry->user_id;
        $this->description = $entry->description;
        $this->link = $entry->link;
        $this->billable = $entry->billable;
    }

    protected function attributes(): array
    {
        [$start, $end] = $this->range();

        return [
            'start' => $start,
            'end' => $end,
            'project_id' => $this->project_id,
            'client_id' => Project::findOrFail($this->project_id)->client_id,
            'work_type_id' => $this->work_type_id,
            'description' => $this->description ?: null,
            'link' => $this->link ?: null,
            'billable' => $this->billable,
        ];
    }

    /**
     * Only admins can log time for somebody else.
     */
    protected function owner(): int
    {
        return Auth::user()->is_admin && $this->user_id ? (int) $this->user_id : Auth::id();
    }

    /**
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    private function range(): array
    {
        return rescue(fn () => [
            Carbon::createFromFormat('Y-m-d H:i', $this->date.' '.$this->start_time),
            Carbon::createFromFormat('Y-m-d H:i', $this->date.' '.$this->end_time)->addDays($this->days),
        ], [null, null], false);
    }
}
