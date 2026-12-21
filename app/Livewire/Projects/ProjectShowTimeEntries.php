<?php

namespace App\Livewire\Projects;

use App\Models\Project;
use App\Models\TimeEntry;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectShowTimeEntries extends Component
{
    use WithPagination;

    public Project $project;

    #[On('refreshProjectsList')]
    #[On('timeEntriesUpdated')]
    public function refresh(): void
    {
        $this->project->refresh();
    }

    #[Computed]
    public function entries()
    {
        return $this->project->time_entries()
            ->finished()
            ->visibleTo(Auth::user())
            ->with(['client', 'project', 'work_type', 'user'])
            ->latest('start')
            ->paginate(10);
    }

    /**
     * Minutes per task or per person, largest first.
     */
    public function split(string $relation): Collection
    {
        return $this->project->time_entries()->finished()->with($relation)->get()
            ->groupBy($relation.'_id')
            ->map(fn (Collection $entries) => (object) [
                'label' => $entries->first()->{$relation}->name ?? $entries->first()->{$relation}->title,
                'minutes' => $entries->sum(fn (TimeEntry $entry) => $entry->minutes()),
            ])
            ->sortByDesc('minutes')
            ->values();
    }

    public function render()
    {
        return view('livewire.projects.project-show-time-entries');
    }
}
