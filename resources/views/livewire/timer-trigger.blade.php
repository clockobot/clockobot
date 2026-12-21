@php
    $entry = $this->timeEntry;
    $project = $this->projects->firstWhere('id', $project_id);
@endphp

<section aria-label="{{ __('ui.timer') }}" class="border-line bg-bg sticky top-0 z-20 border-b">
    <div
        x-data="timer({{ Js::from($entry?->start->toIso8601String()) }})"
        wire:key="timer-{{ $entry?->id ?? 'off' }}-{{ $entry?->start->timestamp }}"
        class="timer-bar relative flex min-h-16 items-start gap-x-5 gap-y-1 px-5 py-2.5 md:px-[clamp(20px,3vw,40px)]"
    >
        <img src="{{ asset($started ? 'images/mascot/head-running.svg' : 'images/mascot/head-asleep.svg') }}" alt="" width="92" height="77" class="timer-face hidden">

        <div class="flex min-w-0 flex-1 flex-wrap items-center gap-x-[18px] gap-y-1 max-md:w-full max-md:[[data-page=dashboard]_&]:flex-col">
            <span x-text="text" role="timer" class="timer-clock font-display min-w-[104px] text-[25px] leading-[42px] font-medium tracking-[-.005em] {{ $started ? '' : 'text-muted' }}">00:00:00</span>
            <span aria-hidden="true" class="bg-line h-6 w-px max-md:hidden"></span>

            <input
                type="text"
                wire:model.live.debounce.600ms="description"
                aria-label="{{ __('timer.description') }}"
                placeholder="{{ __('ui.what_are_you_doing') }}"
                @disabled($disabledTimer)
                class="h-10 min-w-0 flex-[1_1_120px] border-0 bg-transparent p-0 font-semibold outline-none placeholder:font-medium focus-visible:shadow-[0_2px_0_var(--color-app)] max-md:[[data-page=dashboard]_&]:w-full max-md:[[data-page=dashboard]_&]:text-center"
            >

            @unless($disabledTimer)
                <div class="timer-options flex flex-wrap items-center gap-x-[18px]">
                    {{-- Project picker: filters as you type, by project or by client. --}}
                    <div x-data="{ open: false, search: '' }" x-on:keydown.escape="open = false" x-on:click.outside="open = false" class="relative">
                        <button type="button" x-on:click="open = !open; $nextTick(() => open && $refs.search.focus())" :aria-expanded="open" class="flex min-h-10 max-w-52 items-center gap-1 text-sm font-medium {{ $project ? '' : 'text-muted' }}">
                            <span class="truncate">{{ $project?->title ?? __('timer.project') }}</span>
                            <x-ui.icon name="down" size="16" class="text-muted" />
                        </button>
                        <div x-cloak x-show="open" x-transition.opacity.duration.100ms class="border-line bg-bg absolute top-full right-0 z-30 mt-1 w-[320px] max-w-[85vw] rounded-xl border p-3 text-left shadow-[0_10px_30px_rgba(23,31,38,.14)] max-md:-left-6 max-md:right-auto">
                            <div class="relative mb-2">
                                <x-ui.icon name="search" class="text-muted absolute top-[11px] left-[11px]" />
                                <input type="search" x-ref="search" x-model="search" aria-label="{{ __('ui.project_or_client') }}" placeholder="{{ __('ui.project_or_client') }}" class="input h-10 pl-9 text-sm">
                            </div>
                            <div class="max-h-72 overflow-y-auto">
                                @foreach($this->projects as $option)
                                    <button
                                        type="button"
                                        wire:key="project-{{ $option->id }}"
                                        x-show="{{ Js::from(Str::lower($option->title.' '.$option->client?->name)) }}.includes(search.toLowerCase())"
                                        x-on:click="open = false; search = ''; $wire.set('project_id', {{ $option->id }})"
                                        class="hover:bg-track flex w-full items-center justify-between gap-3 rounded-lg px-3 py-1.5 text-left {{ $option->id === $project_id ? 'bg-soft' : '' }}"
                                    >
                                        <span class="min-w-0"><span class="block truncate font-semibold">{{ $option->title }}</span><span class="text-muted block truncate text-[13.5px]">{{ $option->client?->name }}</span></span>
                                        @if($option->id === $project_id)<x-ui.icon name="check" class="text-link" />@endif
                                    </button>
                                @endforeach
                            </div>
                            <div class="border-line mt-2 border-t pt-2">
                                <x-ui.button variant="text" class="px-3" x-on:click="open = false; Livewire.dispatch('openModal', { component: 'modals.projects.add-project-modal' })"><x-ui.icon name="plus" size="16" />{{ __('ui.create_project') }}</x-ui.button>
                            </div>
                        </div>
                    </div>

                    <label class="relative flex min-h-10 max-w-44 items-center gap-1 text-sm font-medium {{ $work_type_id ? '' : 'text-muted' }}">
                        <span class="truncate">{{ $this->workTypes->firstWhere('id', $work_type_id)?->title ?? __('timer.work_type') }}</span>
                        <x-ui.icon name="down" size="16" class="text-muted" />
                        <select wire:model.live="work_type_id" aria-label="{{ __('timer.work_type') }}" class="bg-bg text-ink absolute inset-0 cursor-pointer opacity-0">
                            <option value="">{{ __('timer.choose') }}</option>
                            @foreach($this->workTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->title }}</option>
                            @endforeach
                        </select>
                    </label>

                    <button type="button" role="switch" aria-checked="{{ $billable ? 'true' : 'false' }}" wire:click="$toggle('billable')" class="flex min-h-10 items-center gap-1.5 text-sm font-medium {{ $billable ? '' : 'text-muted' }}">
                        @if($billable)<x-ui.icon name="check" size="16" class="text-link" />@endif
                        {{ $billable ? __('timer.billable') : __('ui.non_billable_short') }}
                    </button>
                </div>
            @endunless
        </div>

        @unless($disabledTimer)
            @if($started)
                <button type="button" wire:click="stopTimer" wire:loading.attr="disabled" wire:target="stopTimer" aria-label="{{ __('ui.stop_timer') }}" title="{{ __('ui.stop_timer') }}" class="border-field bg-bg grid size-[42px] shrink-0 place-items-center rounded-full border max-md:[[data-page=dashboard]_&]:mt-2 max-md:[[data-page=dashboard]_&]:h-12 max-md:[[data-page=dashboard]_&]:w-full">
                    <span aria-hidden="true" class="bg-alert beat size-3 rounded-[3px]"></span>
                </button>
            @else
                <button type="button" wire:click="startTimer" wire:loading.attr="disabled" wire:target="startTimer" aria-label="{{ __('ui.start_timer') }}" title="{{ __('ui.start_timer') }}" class="bg-app text-white hover:bg-[#43b0a4] transition-colors grid size-[42px] shrink-0 place-items-center rounded-full pl-0.5 max-md:[[data-page=dashboard]_&]:mt-2 max-md:[[data-page=dashboard]_&]:h-12 max-md:[[data-page=dashboard]_&]:w-full">
                    <svg aria-hidden="true" width="11" height="12" viewBox="0 0 13 14"><path d="M2 1.5v11a.8.8 0 0 0 1.2.7l8.6-5.500a.8.8 0 0 0 0-1.400L3.200.8A.8.8 0 0 0 2 1.500z" fill="currentColor"/></svg>
                </button>
            @endif
        @endunless
    </div>

    @if($this->isForgotten)
        <div role="alert" class="border-line bg-bg flex flex-wrap items-center gap-3 border-t px-5 py-2.5 md:px-[clamp(20px,3vw,40px)]">
            <img src="{{ asset('images/mascot/head-worried.svg') }}" alt="" width="36" height="30">
            <span class="flex-1 font-medium">{{ __('ui.timer_forgotten', ['hours' => (int) $entry->start->diffInHours(now())]) }}</span>
            <x-ui.button variant="text" x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.stop-time-modal' })">{{ __('ui.fix') }}</x-ui.button>
        </div>
    @endif
</section>
