<?php

namespace App\Livewire;

use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\WorkType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class TimerTrigger extends Component
{
    /** After this many hours the timer was most likely forgotten. */
    public const FORGOTTEN_AFTER_HOURS = 9;

    public string $description = '';

    public ?int $project_id = null;

    public ?int $work_type_id = null;

    public bool $billable = true;

    public bool $disabledTimer = false;

    public bool $started = false;

    #[Computed]
    public function timeEntry(): ?TimeEntry
    {
        return TimeEntry::where('user_id', Auth::id())->whereNull('end')->first();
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
    public function isForgotten(): bool
    {
        return $this->timeEntry !== null && $this->timeEntry->start->diffInHours(now()) >= self::FORGOTTEN_AFTER_HOURS;
    }

    public function mount(): void
    {
        $this->refreshTimeTrigger();
    }

    #[On('refreshTimeTrigger')]
    #[On('refreshClientsList')]
    #[On('refreshProjectsList')]
    #[On('timeEntriesUpdated')]
    public function refreshTimeTrigger(): void
    {
        unset($this->timeEntry, $this->projects, $this->workTypes);

        $this->disabledTimer = Client::doesntExist() || Project::doesntExist() || WorkType::doesntExist();
        $this->started = $this->timeEntry !== null;

        if ($this->started) {
            $this->description = $this->timeEntry->description ?? '';
            $this->project_id = $this->timeEntry->project_id;
            $this->work_type_id = $this->timeEntry->work_type_id;
            $this->billable = $this->timeEntry->billable;
        }
    }

    /**
     * While the timer runs, every change is saved right away.
     */
    public function updated(string $property): void
    {
        if (in_array($property, ['description', 'project_id', 'work_type_id', 'billable'], true)) {
            $this->timeEntry?->update($this->fields());
        }
    }

    public function startTimer(): void
    {
        if (is_null($this->timeEntry) && ! $this->disabledTimer) {
            TimeEntry::create([...$this->fields(), 'user_id' => Auth::id(), 'start' => now()]);
        }

        $this->dispatch('timeEntriesUpdated');
    }

    /**
     * Take up an earlier task again. A timer that already runs is left alone.
     */
    #[On('startAutoTimer')]
    public function startAutoTimer($client_id = null, $project_id = null, $work_type_id = null, $description = null): void
    {
        if (! is_null($this->timeEntry)) {
            $this->dispatch('notify', ['type' => 'warning', 'message' => __('ui.timer_already_running')]);

            return;
        }

        $this->project_id = $project_id;
        $this->work_type_id = $work_type_id;
        $this->description = $description ?? '';
        $this->billable = true;

        $this->startTimer();
    }

    /**
     * Save straight away when nothing is missing, otherwise ask for the rest.
     */
    public function stopTimer(): void
    {
        $entry = $this->timeEntry;

        if (is_null($entry)) {
            $this->dispatch('timeEntriesUpdated');

            return;
        }

        if (is_null($entry->project_id) || is_null($entry->work_type_id) || $this->isForgotten) {
            $this->dispatch('openModal', component: 'modals.time-entries.stop-time-modal');

            return;
        }

        $entry->update(['end' => now()]);
        $this->reset('description', 'project_id', 'work_type_id', 'billable');

        $this->dispatch('timeEntriesUpdated');
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => __('ui.time_added', ['time' => format_minutes($entry->minutes()), 'project' => $entry->project->title]),
            'action' => [
                'label' => __('timer.modify'),
                'event' => 'openModal',
                'params' => ['component' => 'modals.time-entries.edit-time-entry-modal', 'arguments' => ['id' => $entry->id]],
            ],
        ]);
    }

    /**
     * The client always follows the project.
     */
    private function fields(): array
    {
        return [
            'description' => $this->description ?: null,
            'project_id' => $this->project_id ?: null,
            'client_id' => Project::find($this->project_id)?->client_id,
            'work_type_id' => $this->work_type_id ?: null,
            'billable' => $this->billable,
        ];
    }

    public function render()
    {
        return view('livewire.timer-trigger');
    }
}
