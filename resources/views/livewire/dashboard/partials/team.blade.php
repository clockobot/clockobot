@php $now = $this->position(now()); @endphp

<section aria-label="{{ __('ui.team_day') }}" class="cq">
    <div class="lane-row !items-end">
        <span class="lane-spacer"></span>
        <div class="lane lane-head text-muted relative h-14">
            @if($this->isToday)
                <img src="{{ asset($this->team->contains('running', '!=', null) ? 'images/mascot/head-running.svg' : 'images/mascot/head-asleep.svg') }}" alt="{{ __('ui.it_is', ['time' => now()->format('H:i')]) }}" width="40" height="33" class="absolute top-0 -ml-5" style="left:{{ $now }}%">
                <div aria-hidden="true" class="bg-ink absolute top-[30px] bottom-0 w-[1.5px]" style="left:{{ $now }}%"></div>
            @endif
            @include('livewire.dashboard.partials.hours', ['offset' => 'top:35px;'])
        </div>
        <div class="lane-hours text-muted grid grid-cols-2 gap-2.5 text-right text-[13px]"><span>{{ $this->isToday ? __('timer.today') : __('ui.day') }}</span><span>{{ __('ui.week') }}</span></div>
    </div>

    <ul>
        @foreach($this->team as $member)
            <li wire:key="member-{{ $member->user->id }}" class="lane-row">
                <div class="flex min-w-0 items-center gap-[11px] py-1.5">
                    <x-ui.avatar :user="$member->user" />
                    <div class="min-w-0 text-[13.5px] leading-[1.4]">
                        <div class="truncate text-[15px] font-semibold">{{ $member->user->name }}</div>
                        @if($member->running)
                            <span class="text-link flex items-center gap-1.5"><span aria-hidden="true" class="bg-app-deep size-[7px] shrink-0 rounded-full"></span><span class="truncate">{{ $member->running->project?->title ?? __('ui.running') }}</span></span>
                        @else
                            <span class="text-muted">{{ $member->last ? __('ui.stopped_at', ['time' => $member->last->end->format('H:i')]) : __('ui.no_entry_short') }}</span>
                        @endif
                    </div>
                </div>

                <div class="lane relative h-[58px]">
                    <div aria-hidden="true" class="bg-line absolute inset-x-0 top-1/2 h-px"></div>
                    @foreach($member->entries as $entry)
                        @php
                            $left = $this->position($entry->start);
                            $width = max(.4, $this->position($entry->end ?? now()) - $left);
                            $label = ($entry->project?->title ?? __('ui.no_project')).', '.__('ui.from_to', ['from' => $entry->start->format('H:i'), 'to' => ($entry->end ?? now())->format('H:i')]);
                        @endphp
                        <button type="button" @if($entry->end) x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.edit-time-entry-modal', arguments: { id: {{ $entry->id }} } })" @endif title="{{ $label }}" aria-label="{{ $label }}" class="absolute top-[calc(50%-7px)] h-3.5 rounded-[4px] {{ is_null($entry->end) ? 'bg-app-deep' : ($entry->billable ? 'bg-app' : 'bg-free') }}" style="left:{{ $left }}%;width:calc({{ $width }}% - 2px)"></button>
                    @endforeach
                    @if($this->isToday)<div aria-hidden="true" class="bg-ink pointer-events-none absolute inset-y-0 w-[1.5px]" style="left:{{ $now }}%"></div>@endif
                </div>

                <div class="lane-hours grid grid-cols-2 gap-2.5 text-right whitespace-nowrap">
                    <span class="font-display text-base font-semibold">{{ format_minutes($member->day) }}</span>
                    <span class="text-muted">{{ format_minutes($member->week) }}</span>
                </div>
            </li>
        @endforeach
    </ul>
</section>
