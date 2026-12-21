<?php

namespace App\Livewire\Dashboard;

use App\Models\Client;
use App\Models\Project;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\WorkType;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class Today extends Component
{
    /** Shorter holes are breaks, not something to fill in. */
    private const GAP_MINUTES = 30;

    /** Projects show up in the budgets from this share of their estimate. */
    private const BUDGET_THRESHOLD = 75;

    #[Url(except: '')]
    public string $date = '';

    #[Url(except: 'me')]
    public string $view = 'me';

    #[On('timeEntriesUpdated')]
    #[On('refreshClientsList')]
    #[On('refreshProjectsList')]
    public function refresh(): void {}

    public function showDay(string $date): void
    {
        $this->date = $date;
    }

    public function showView(string $view): void
    {
        $this->view = $view;
    }

    #[Computed]
    public function day(): CarbonImmutable
    {
        $day = rescue(fn () => CarbonImmutable::createFromFormat('Y-m-d', $this->date), report: false);

        return ($this->date !== '' && $day ? $day : CarbonImmutable::now())->startOfDay();
    }

    /**
     * The hours of colleagues are for admins only, whatever the address bar says.
     */
    #[Computed]
    public function isTeam(): bool
    {
        return $this->view === 'team' && Auth::user()->is_admin;
    }

    #[Computed]
    public function isToday(): bool
    {
        return $this->day->isToday();
    }

    /**
     * Every entry of the week, running ones included.
     */
    #[Computed]
    public function weekEntries(): Collection
    {
        return TimeEntry::with(['client', 'project', 'work_type', 'user'])
            ->when(! $this->isTeam, fn ($query) => $query->where('user_id', Auth::id()))
            ->whereBetween('start', [$this->day->startOfWeek(), $this->day->endOfWeek()])
            ->orderBy('start')
            ->get();
    }

    #[Computed]
    public function dayEntries(): Collection
    {
        return $this->weekEntries->filter(fn (TimeEntry $entry) => $entry->start->isSameDay($this->day))->values();
    }

    /**
     * Monday to Friday, the weekend only when somebody worked.
     */
    #[Computed]
    public function weekDays(): Collection
    {
        $capacity = 480 * ($this->isTeam ? max(1, $this->members->count()) : 1);

        return collect(range(0, 6))
            ->map(function (int $offset) use ($capacity) {
                $day = $this->day->startOfWeek()->addDays($offset);
                $entries = $this->weekEntries->filter(fn (TimeEntry $entry) => $entry->start->isSameDay($day));
                $billable = $entries->where('billable', true)->sum(fn (TimeEntry $entry) => $entry->minutes());
                $total = $entries->sum(fn (TimeEntry $entry) => $entry->minutes());

                return (object) [
                    'date' => $day,
                    'minutes' => $total,
                    'billable' => min(100, $billable / $capacity * 100),
                    'free' => min(100, ($total - $billable) / $capacity * 100),
                    'weekend' => $day->isWeekend(),
                ];
            })
            ->reject(fn ($day) => $day->weekend && $day->minutes === 0 && ! $day->date->isSameDay($this->day))
            ->values();
    }

    /**
     * First and last hour of the timeline: 8 to 18, wider when the day needs it.
     *
     * @return array{0: int, 1: int}
     */
    #[Computed]
    public function hours(): array
    {
        $starts = $this->dayEntries->map(fn (TimeEntry $entry) => $entry->start->hour);
        $ends = $this->dayEntries->map(function (TimeEntry $entry) {
            $end = $entry->end ?? now();

            return $end->isSameDay($entry->start) ? (int) ceil($end->hour + $end->minute / 60) : 24;
        });

        $first = min(8, $starts->min() ?? 8);
        $last = max(18, $ends->max() ?? 18, $this->isToday ? min(24, now()->hour + 1) : 0);

        // An even span keeps one label every two hours.
        return [$first, $last + (($last - $first) % 2 && $last < 24 ? 1 : 0)];
    }

    /**
     * Position on the timeline, in percent.
     */
    public function position(\DateTimeInterface $time): float
    {
        [$first, $last] = $this->hours;
        $minutes = $this->day->diffInMinutes($time, false) - $first * 60;

        return round(min(100, max(0, $minutes / (($last - $first) * 60) * 100)), 2);
    }

    /**
     * What the timeline draws: the entries, and the holes that can be filled in.
     */
    #[Computed]
    public function segments(): Collection
    {
        $segments = collect();
        $cursor = null;

        foreach ($this->dayEntries as $entry) {
            if ($cursor && $cursor->diffInMinutes($entry->start, false) >= self::GAP_MINUTES) {
                $segments->push($this->gap($cursor, $entry->start));
            }

            $end = $entry->end ?? now();
            $segments->push((object) [
                'gap' => false,
                'entry' => $entry,
                'left' => $this->position($entry->start),
                'width' => max(.4, $this->position($end) - $this->position($entry->start)),
                'minutes' => $entry->minutes(),
            ]);

            $cursor = $cursor && $cursor->greaterThan($end) ? $cursor : $end;
        }

        return $segments;
    }

    private function gap($from, $to): object
    {
        return (object) [
            'gap' => true,
            'from' => $from,
            'to' => $to,
            'left' => $this->position($from),
            'width' => $this->position($to) - $this->position($from),
            'minutes' => (int) $from->diffInMinutes($to),
        ];
    }

    #[Computed]
    public function members(): Collection
    {
        return User::orderBy('name')->get();
    }

    /**
     * One row per person for the team view.
     */
    #[Computed]
    public function team(): Collection
    {
        return $this->members->map(function (User $user) {
            $week = $this->weekEntries->where('user_id', $user->id);
            $day = $this->dayEntries->where('user_id', $user->id)->values();

            return (object) [
                'user' => $user,
                'entries' => $day,
                'running' => $day->first(fn (TimeEntry $entry) => is_null($entry->end)),
                'last' => $day->last(),
                'day' => $day->sum(fn (TimeEntry $entry) => $entry->minutes()),
                'week' => $week->sum(fn (TimeEntry $entry) => $entry->minutes()),
            ];
        });
    }

    #[Computed]
    public function budgets(): Collection
    {
        return Project::with('time_entries:id,project_id,start,end')
            ->where('hour_estimate', '>', 0)
            ->get()
            ->filter(fn (Project $project) => $project->hours_consumption() >= self::BUDGET_THRESHOLD)
            ->sortByDesc(fn (Project $project) => $project->hours_consumption())
            ->take(3)
            ->values();
    }

    /**
     * First run: what is still missing before the timer can start.
     */
    #[Computed]
    public function setup(): ?object
    {
        $steps = (object) [
            'client' => Client::first(),
            'project' => Project::first(),
            'work_type' => WorkType::first(),
        ];

        return $steps->client && $steps->project && $steps->work_type ? null : $steps;
    }

    public function render()
    {
        return view('livewire.dashboard.today');
    }
}
