<div class="contents" @if($this->isToday) wire:poll.60s @endif>
    @if($this->setup && ! $this->isTeam)
        @include('livewire.dashboard.partials.setup', ['steps' => $this->setup])
    @else
        @php
            $running = $this->dayEntries->whereNull('end');
            $dayMinutes = $this->dayEntries->sum(fn ($entry) => $entry->minutes());
            $dayTitle = Str::ucfirst($this->day->isoFormat('dddd D MMMM'));
            $summary = $this->isTeam && $running->isNotEmpty()
                ? trans_choice('ui.timers_running', $running->count()).', '.format_minutes($dayMinutes)
                : format_minutes($dayMinutes);
        @endphp

        <header class="flex items-center justify-between gap-3.5">
            <div class="flex min-w-0 flex-1 flex-wrap items-baseline gap-x-3.5 gap-y-1">
                <h1 class="font-display text-[19px] leading-tight font-semibold tracking-[-.012em] md:text-[27px]">{{ $dayTitle }}</h1>
                <span class="text-muted">{{ $summary }}</span>
            </div>

            @if(Auth::user()->is_admin)
                <div role="group" aria-label="{{ __('timer.show') }}" class="bg-track flex shrink-0 gap-0.5 rounded-[10px] p-[3px]">
                    @foreach(['me' => __('ui.me'), 'team' => __('ui.team')] as $value => $label)
                        @php $active = $this->isTeam === ($value === 'team'); @endphp
                        <button type="button" wire:click="showView('{{ $value }}')" aria-pressed="{{ $active ? 'true' : 'false' }}" class="min-h-9 rounded-[7px] px-3 text-sm md:px-4 {{ $active ? 'bg-bg font-semibold' : 'text-muted font-medium' }}">{{ $label }}</button>
                    @endforeach
                </div>
            @endif
        </header>

        @include($this->isTeam ? 'livewire.dashboard.partials.team' : 'livewire.dashboard.partials.timeline')

        <div class="text-muted -mt-3.5 flex flex-wrap gap-x-[18px] gap-y-1 text-[13px]">
            <span class="flex items-center gap-[7px]"><span aria-hidden="true" class="bg-app h-1.5 w-3.5 rounded-sm"></span>{{ __('timer.billable') }}</span>
            <span class="flex items-center gap-[7px]"><span aria-hidden="true" class="bg-free h-1.5 w-3.5 rounded-sm"></span>{{ __('ui.non_billable_short') }}</span>
        </div>

        @include('livewire.dashboard.partials.week')

        <section class="flex flex-col gap-1">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-[17px] font-semibold">{{ $this->isTeam ? __('ui.latest_entries') : __('ui.day_entries') }}</h2>
                @if($this->isTeam)
                    <x-ui.button variant="text" :href="route('time_entries.index', ['user_id' => ''])" wire:navigate>{{ __('ui.all_entries') }}</x-ui.button>
                @else
                    <x-ui.button variant="text" x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.add-manual-time-entry-modal', arguments: { date: '{{ $this->day->toDateString() }}' } })">{{ __('timer.add_time_entries') }}</x-ui.button>
                @endif
            </div>

            @php $finished = $this->dayEntries->whereNotNull('end')->sortByDesc('start')->when($this->isTeam, fn ($entries) => $entries->take(6)); @endphp

            <ul class="border-line border-t">
                @forelse($finished as $entry)
                    <li wire:key="entry-{{ $entry->id }}" class="row-line entry-row flex flex-wrap items-center gap-x-6 py-[9px]">
                        <div class="flex min-w-0 flex-[999_1_260px] items-center gap-3">
                            @if($this->isTeam)<x-ui.avatar :user="$entry->user" />@endif
                            <div class="min-w-0">
                                <button type="button" x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.edit-time-entry-modal', arguments: { id: {{ $entry->id }} } })" class="block max-w-full text-left hover:[&>:first-child]:underline"><x-ui.entry :entry="$entry" /></button>
                            </div>
                        </div>
                        <div class="flex flex-[1_1_250px] items-center gap-4">
                            <span class="text-muted flex-1 whitespace-nowrap">{{ __('ui.from_to', ['from' => $entry->start->format('H:i'), 'to' => $entry->end->format('H:i')]) }}</span>
                            <span class="font-display min-w-16 text-right text-base font-semibold whitespace-nowrap">{{ format_minutes($entry->minutes()) }}</span>
                            @if($this->isTeam)
                                <x-ui.entry-menu :entry="$entry" />
                            @else
                                <button type="button" x-on:click="Livewire.dispatch('startAutoTimer', { client_id: {{ $entry->client_id ?? 'null' }}, project_id: {{ $entry->project_id ?? 'null' }}, work_type_id: {{ $entry->work_type_id ?? 'null' }}, description: {{ Js::from($entry->description) }} })" aria-label="{{ __('ui.resume') }}" title="{{ __('ui.resume') }}" class="text-link hover:bg-track grid size-10 place-items-center rounded-full"><svg aria-hidden="true" width="11" height="12" viewBox="0 0 13 14"><path d="M2 1.5v11a.8.8 0 0 0 1.2.7l8.6-5.5a.8.8 0 0 0 0-1.4L3.2.8A.8.8 0 0 0 2 1.5z" fill="currentColor"/></svg></button>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="row-line text-muted py-5">{{ $this->isToday ? __('ui.nothing_today') : __('ui.nothing_that_day') }}</li>
                @endforelse
            </ul>
        </section>

        @if($this->budgets->isNotEmpty())
            <section class="flex flex-col gap-3.5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="font-display text-[17px] font-semibold">{{ __('ui.budgets') }}</h2>
                    <x-ui.button variant="text" :href="route('projects.index')" wire:navigate>{{ __('ui.all_projects') }}</x-ui.button>
                </div>
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(240px,100%),1fr))] gap-x-10 gap-y-6">
                    @foreach($this->budgets as $project)
                        <div wire:key="budget-{{ $project->id }}" class="flex flex-col gap-2">
                            <div class="flex min-h-7 items-center gap-2">
                                @if($project->hours_consumption() > 100)<img src="{{ asset('images/mascot/head-worried.svg') }}" alt="" width="32" height="27">@endif
                                <a href="{{ route('projects.show', $project->id) }}" wire:navigate class="font-semibold hover:underline">{{ $project->title }}</a>
                            </div>
                            <x-ui.bar :percent="$project->hours_consumption()" :aria-label="$project->title" />
                            <p class="text-[13.5px] {{ $project->hours_consumption() > 100 ? 'text-warn' : 'text-muted' }}">{{ $project->budgetSummary() }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
</div>
