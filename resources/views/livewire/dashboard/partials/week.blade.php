@php $isCurrent = $this->day->isCurrentWeek(); @endphp

<section class="flex flex-col gap-2">
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-1">
            <h2 class="font-display text-[17px] font-semibold">{{ $isCurrent ? __('timer.this_week') : __('ui.week_of', ['date' => $this->day->startOfWeek()->isoFormat('D MMMM')]) }}</h2>
            <button type="button" wire:click="showDay('{{ $this->day->subWeek()->toDateString() }}')" aria-label="{{ __('ui.previous_week') }}" class="text-muted hover:bg-track ml-1 grid size-8 place-items-center rounded-lg"><x-ui.icon name="back" size="16" /></button>
            <button type="button" wire:click="showDay('{{ $this->day->addWeek()->toDateString() }}')" aria-label="{{ __('ui.next_week') }}" class="text-muted hover:bg-track grid size-8 place-items-center rounded-lg"><x-ui.icon name="back" size="16" class="rotate-180" /></button>
            @unless($this->isToday)<x-ui.button variant="text" wire:click="showDay('')" class="!min-h-8">{{ __('timer.today') }}</x-ui.button>@endunless
        </div>
        <span class="font-display text-base font-semibold">{{ format_minutes($this->weekDays->sum('minutes')) }}</span>
    </div>

    <div class="cq -mx-2.5 overflow-x-auto">
        <div class="grid gap-1.5" style="grid-template-columns:repeat({{ $this->weekDays->count() }},minmax(56px,1fr))">
            @foreach($this->weekDays as $weekDay)
                @php $active = $weekDay->date->isSameDay($this->day); @endphp
                <button type="button" wire:key="day-{{ $weekDay->date->toDateString() }}" wire:click="showDay('{{ $weekDay->date->toDateString() }}')" aria-pressed="{{ $active ? 'true' : 'false' }}" class="flex min-w-0 flex-col gap-[7px] rounded-[9px] px-2.5 pt-[9px] pb-[11px] text-left text-sm {{ $active ? 'bg-soft' : 'hover:bg-track' }}">
                    <span class="day-head flex w-full justify-between gap-x-2">
                        <span class="{{ $active ? 'text-link font-semibold' : 'text-muted' }}">{{ Str::ucfirst(rtrim($weekDay->date->isoFormat('ddd'), '.')) }} {{ $weekDay->date->day }}</span>
                        <span class="whitespace-nowrap {{ $active ? 'font-semibold' : 'font-medium' }}">{{ format_minutes($weekDay->minutes) }}</span>
                    </span>
                    <span aria-hidden="true" class="bg-track flex h-1 w-full gap-0.5 overflow-hidden rounded-sm">
                        <span class="{{ $active ? 'bg-app-deep' : 'bg-app' }}" style="width:{{ round($weekDay->billable, 1) }}%"></span>
                        <span class="bg-free" style="width:{{ round($weekDay->free, 1) }}%"></span>
                    </span>
                </button>
            @endforeach
        </div>
    </div>
</section>
