<?php

namespace App\Livewire\TimeEntries;

use App\Exports\ReportExport;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class TimeEntriesIndex extends Component
{
    use WithPagination;

    public const PERIODS = ['week', 'last_week', 'month', 'last_month', 'all'];

    #[Url(except: '')]
    public string $query = '';

    #[Url(except: 'all')]
    public string $period = 'all';

    #[Url(except: '')]
    public string $project_id = '';

    #[Url]
    public ?string $user_id = null;

    #[Url(except: '')]
    public string $billable = '';

    #[On('timeEntriesUpdated')]
    public function refresh(): void {}

    public function mount(): void
    {
        $this->user_id ??= (string) Auth::id();
    }

    public function updated(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('query', 'period', 'project_id', 'billable');
        $this->user_id = (string) Auth::id();
        $this->resetPage();
    }

    #[Computed]
    public function projects(): Collection
    {
        return Project::orderBy('title')->get(['id', 'title']);
    }

    #[Computed]
    public function users(): Collection
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function isFiltered(): bool
    {
        return $this->query !== '' || $this->period !== 'all' || $this->project_id !== '' || $this->billable !== ''
            || $this->user_id !== (string) Auth::id();
    }

    #[Computed]
    public function time_entries()
    {
        return $this->filtered()
            ->with(['client', 'project', 'work_type', 'user'])
            ->latest('start')
            ->paginate(15);
    }

    /**
     * Totals of every filtered entry, not only the ones on this page.
     *
     * @return object{total: int, billable: int, free: int}
     */
    #[Computed]
    public function totals(): object
    {
        return TimeEntry::split($this->filtered()->get(['id', 'start', 'end', 'billable']));
    }

    /**
     * Totals cover whole days, even when a day continues on the next page.
     */
    #[Computed]
    public function dayTotals(): Collection
    {
        $entries = $this->time_entries->getCollection();

        if ($entries->isEmpty()) {
            return collect();
        }

        return $this->filtered()
            ->whereBetween('start', [$entries->last()->start->copy()->startOfDay(), $entries->first()->start->copy()->endOfDay()])
            ->get(['id', 'start', 'end'])
            ->groupBy(fn (TimeEntry $entry) => $entry->start->toDateString())
            ->map(fn (Collection $day) => $day->sum(fn (TimeEntry $entry) => $entry->minutes()));
    }

    public function export()
    {
        return Excel::download(new ReportExport($this->filtered()->latest('start')->get()), 'report.xlsx');
    }

    private function filtered(): Builder
    {
        [$from, $to] = match ($this->period) {
            'week' => [now()->startOfWeek(), now()->endOfWeek()],
            'last_week' => [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()],
            'month' => [now()->startOfMonth(), now()->endOfMonth()],
            'last_month' => [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()],
            default => [null, null],
        };

        return TimeEntry::finished()
            ->visibleTo(Auth::user())
            ->when($from, fn ($query) => $query->whereBetween('start', [$from, $to]))
            ->when($this->query !== '', fn ($query) => $query->where('description', 'like', '%'.$this->query.'%'))
            ->when($this->project_id !== '', fn ($query) => $query->where('project_id', (int) $this->project_id))
            ->when($this->user_id, fn ($query) => $query->where('user_id', (int) $this->user_id))
            ->when($this->billable !== '', fn ($query) => $query->where('billable', $this->billable === '1'));
    }

    public function render()
    {
        return view('livewire.time-entries.time-entries-index');
    }
}
