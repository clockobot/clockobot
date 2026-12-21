<?php

namespace App\Livewire\Reporting;

use App\Exports\ReportExport;
use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class ReportingIndex extends Component
{
    public const GROUPS = ['client', 'project', 'user', 'work_type', 'entries'];

    #[Url(except: '')]
    public $client_id = '';

    #[Url(except: '')]
    public $project_id = '';

    #[Url(except: '')]
    public $user_id = '';

    #[Url]
    public ?string $start_date = null;

    #[Url]
    public ?string $end_date = null;

    #[Url(except: 'client')]
    public string $group = 'client';

    public function mount(): void
    {
        $this->start_date ??= now()->startOfMonth()->min(now()->subWeek())->toDateString();
        $this->end_date ??= now()->toDateString();
    }

    #[On('timeEntriesUpdated')]
    public function refresh(): void {}

    /**
     * A project belongs to one client, it makes no sense once the client changed.
     */
    public function updatedClientId(): void
    {
        $this->project_id = '';
    }

    #[Computed]
    public function clients(): Collection
    {
        return Client::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function projects(): Collection
    {
        return Project::orderBy('title')
            ->when($this->client_id, fn ($query) => $query->where('client_id', (int) $this->client_id))
            ->get(['id', 'title']);
    }

    #[Computed]
    public function users(): Collection
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function time_entries(): Collection
    {
        return TimeEntry::finished()
            ->visibleTo(Auth::user())
            ->with(['client', 'project', 'work_type', 'user'])
            ->when($this->client_id, fn ($query) => $query->where('client_id', (int) $this->client_id))
            ->when($this->project_id, fn ($query) => $query->where('project_id', (int) $this->project_id))
            ->when($this->user_id, fn ($query) => $query->where('user_id', (int) $this->user_id))
            ->when($this->date($this->start_date), fn ($query, $date) => $query->where('start', '>=', $date->startOfDay()))
            ->when($this->date($this->end_date), fn ($query, $date) => $query->where('start', '<=', $date->endOfDay()))
            ->orderBy('start', 'desc')
            ->get();
    }

    /**
     * @return object{total: int, billable: int, free: int}
     */
    #[Computed]
    public function totals(): object
    {
        return $this->sum($this->time_entries);
    }

    #[Computed]
    public function rows(): Collection
    {
        $relation = in_array($this->group, self::GROUPS, true) && $this->group !== 'entries' ? $this->group : 'client';

        return $this->time_entries
            ->groupBy($relation.'_id')
            ->map(function (Collection $entries) use ($relation) {
                $model = $entries->first()->{$relation};

                return (object) [
                    'id' => $model->id,
                    'label' => $model->name ?? $model->title,
                    ...(array) $this->sum($entries),
                ];
            })
            ->sortByDesc('total')
            ->values();
    }

    public function resetData(): void
    {
        $this->reset('client_id', 'project_id', 'user_id', 'start_date', 'end_date');
        $this->mount();
    }

    public function export()
    {
        return Excel::download(new ReportExport($this->time_entries), 'report.xlsx');
    }

    private function sum(Collection $entries): object
    {
        $total = $entries->sum(fn (TimeEntry $entry) => $entry->minutes());
        $billable = $entries->where('billable', true)->sum(fn (TimeEntry $entry) => $entry->minutes());

        return (object) ['total' => $total, 'billable' => $billable, 'free' => $total - $billable];
    }

    private function date(?string $value): ?Carbon
    {
        return $value ? rescue(fn () => Carbon::createFromFormat('Y-m-d', $value), report: false) : null;
    }

    public function render()
    {
        return view('livewire.reporting.reporting-index');
    }
}
