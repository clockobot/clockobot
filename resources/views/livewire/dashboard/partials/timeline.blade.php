@php [$first, $last] = $this->hours; $span = $last - $first; $now = $this->position(now()); $isRunning = $this->dayEntries->contains(fn ($entry) => is_null($entry->end)); @endphp

<section aria-label="{{ __('ui.my_day') }}" class="cq">
    <div class="tl relative h-[108px]">
        <div aria-hidden="true" class="bg-field absolute inset-x-0 top-[58.5px] h-px"></div>

        @foreach($this->segments as $segment)
            @if($segment->gap)
                @php $open = "Livewire.dispatch('openModal', { component: 'modals.time-entries.add-manual-time-entry-modal', arguments: { date: '".$this->day->toDateString()."', start: '".$segment->from->format('H:i')."', end: '".$segment->to->format('H:i')."' } })"; @endphp
                @if($segment->width >= 9)
                    <div class="tl-label text-muted absolute top-0 text-[13px] leading-[1.35]" style="left:{{ $segment->left }}%;width:{{ $segment->width }}%">
                        <div class="truncate">{{ __('ui.gap', ['time' => format_minutes($segment->minutes)]) }}</div>
                        <button type="button" x-on:click="{{ $open }}" class="text-link font-semibold hover:underline">{{ __('ui.fill_gap') }}</button>
                    </div>
                @endif
                <button type="button" x-on:click="{{ $open }}" title="{{ __('ui.gap', ['time' => format_minutes($segment->minutes)]) }}" aria-label="{{ __('ui.fill_gap_from', ['from' => $segment->from->format('H:i'), 'to' => $segment->to->format('H:i')]) }}" class="border-muted bg-bg hover:bg-soft absolute top-[52px] h-3.5 rounded-[4px] border border-dashed" style="left:{{ $segment->left }}%;width:calc({{ $segment->width }}% - 3px)"></button>
            @else
                @php
                    $entry = $segment->entry;
                    $label = $entry->project?->title ?? ($entry->description ?: __('ui.no_project'));
                    $color = is_null($entry->end) ? 'bg-app-deep' : ($entry->billable ? 'bg-app' : 'bg-free');
                @endphp
                @if($segment->width >= 6)
                    <div class="tl-label absolute top-0 pr-1.5 text-[13px] leading-[1.35]" style="left:{{ $segment->left }}%;width:{{ is_null($entry->end) ? max($segment->width, 6) : $segment->width }}%">
                        <div class="truncate font-semibold">{{ $label }}</div>
                        <div class="text-muted truncate">{{ is_null($entry->end) ? __('ui.running') : format_minutes($segment->minutes) }}</div>
                    </div>
                @endif
                <button type="button" @if($entry->end) x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.edit-time-entry-modal', arguments: { id: {{ $entry->id }} } })" @endif title="{{ $label }}, {{ format_minutes($segment->minutes) }}" aria-label="{{ $label }}, {{ format_minutes($segment->minutes) }}" class="{{ $color }} absolute top-[52px] h-3.5 rounded-[4px]" style="left:{{ $segment->left }}%;width:calc({{ $segment->width }}% - 3px)"></button>
            @endif
        @endforeach

        @if($this->isToday)
            <div aria-hidden="true" class="bg-ink pointer-events-none absolute top-[46px] h-[35px] w-[1.5px]" style="left:{{ $now }}%"></div>
            <img src="{{ asset($isRunning ? 'images/mascot/head-running.svg' : 'images/mascot/head-asleep.svg') }}" alt="{{ __('ui.it_is', ['time' => now()->format('H:i')]) }}" width="40" height="33" class="pointer-events-none absolute top-4 -ml-5" style="left:{{ $now }}%">
        @endif

        @for($hour = 0; $hour <= $span; $hour++)
            <div aria-hidden="true" class="bg-field absolute top-[74px] w-px {{ $hour % 2 ? 'h-1' : 'h-[7px]' }}" style="left:calc({{ round($hour / $span * 100, 2) }}% - {{ $hour === $span ? 1 : 0 }}px)"></div>
        @endfor
        <div class="text-muted">@include('livewire.dashboard.partials.hours', ['offset' => 'top:86px;'])</div>
    </div>
</section>
