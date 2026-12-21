<div class="contents">
    <x-ui.heading :title="__('timer.time_entries')">
        <x-ui.button wire:click="export" wire:loading.attr="disabled" wire:target="export">{{ __('timer.export') }}</x-ui.button>
        <x-ui.button variant="main" x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.add-manual-time-entry-modal' })">{{ __('timer.add_time_entries') }}</x-ui.button>
    </x-ui.heading>

    <div class="flex flex-wrap gap-2.5">
        <x-ui.search :label="__('ui.search_task')" />

        <select wire:model.live="period" aria-label="{{ __('ui.period') }}" class="chip">
            @foreach(App\Livewire\TimeEntries\TimeEntriesIndex::PERIODS as $value)
                <option value="{{ $value }}">{{ __('ui.period_'.$value) }}</option>
            @endforeach
        </select>

        <select wire:model.live="project_id" aria-label="{{ __('timer.project') }}" class="chip">
            <option value="">{{ __('ui.all_projects') }}</option>
            @foreach($this->projects as $project)
                <option value="{{ $project->id }}">{{ $project->title }}</option>
            @endforeach
        </select>

        @if(Auth::user()->is_admin)
            <select wire:model.live="user_id" aria-label="{{ __('timer.user') }}" class="chip">
                <option value="">{{ __('ui.whole_team') }}</option>
                @foreach($this->users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        @endif

        <select wire:model.live="billable" aria-label="{{ __('timer.billable') }}" class="chip">
            <option value="">{{ __('ui.billable_or_not') }}</option>
            <option value="1">{{ __('timer.billable') }}</option>
            <option value="0">{{ __('ui.non_billable_short') }}</option>
        </select>

        @if($this->isFiltered)
            <x-ui.button variant="text" wire:click="resetFilters">{{ __('timer.reset') }}</x-ui.button>
        @endif
    </div>

    @forelse($this->time_entries->getCollection()->groupBy(fn ($entry) => $entry->start->toDateString()) as $day => $entries)
        <section wire:key="day-{{ $day }}">
            <div class="border-ink flex items-baseline justify-between gap-4 border-b pb-1.5">
                <h2 class="font-semibold">{{ Str::ucfirst($entries->first()->start->isoFormat($entries->first()->start->isCurrentYear() ? 'dddd D MMMM' : 'dddd D MMMM YYYY')) }}</h2>
                <span class="font-display text-base font-semibold">{{ format_minutes($this->dayTotals[$day] ?? 0) }}</span>
            </div>
            <ul>
                @foreach($entries as $entry)
                    <li wire:key="entry-{{ $entry->id }}" class="row-line flex flex-wrap items-center gap-x-6 py-2">
                        <div class="flex min-w-0 flex-[999_1_300px] items-center gap-3">
                            @if($user_id === '')<x-ui.avatar :user="$entry->user" />@endif
                            <div class="min-w-0"><x-ui.entry :entry="$entry" /></div>
                        </div>
                        <div class="flex flex-[1_1_460px] items-center gap-4 max-md:flex-[1_1_100%]">
                            <span class="min-w-0 flex-1 truncate">{{ $entry->work_type->title }}</span>
                            <span class="text-muted w-32 whitespace-nowrap max-md:w-auto">{{ __('ui.from_to', ['from' => $entry->start->format('H:i'), 'to' => $entry->end->format('H:i')]) }}</span>
                            <span class="font-display w-20 text-right text-base font-semibold whitespace-nowrap max-md:w-auto">{{ format_minutes($entry->minutes()) }}</span>
                            <div class="w-10"><x-ui.entry-menu :entry="$entry" /></div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    @empty
        <x-ui.empty :title="__('timer.no_entry')">{{ $this->isFiltered ? __('ui.try_other_filters') : __('ui.start_first_entry') }}</x-ui.empty>
    @endforelse

    {{ $this->time_entries->links() }}
</div>
