@php
    $rows = [
        ['done' => $steps->client, 'title' => __('timer.add_client'), 'text' => $steps->client?->name ?? __('ui.setup_client'), 'modal' => 'modals.clients.add-client-modal', 'action' => __('timer.add')],
        ['done' => $steps->project, 'title' => __('ui.create_project'), 'text' => $steps->project?->title ?? __('ui.setup_project'), 'modal' => $steps->client ? 'modals.projects.add-project-modal' : null, 'action' => __('ui.create')],
        ['done' => $steps->work_type, 'title' => __('ui.setup_type_title'), 'text' => $steps->work_type?->title ?? __('ui.setup_type'), 'href' => route('work_types.index'), 'action' => __('ui.define')],
    ];
    $left = collect($rows)->whereNull('done')->count();
    $next = collect($rows)->search(fn ($row) => is_null($row['done']));
@endphp

<div class="flex flex-wrap items-center gap-x-16 gap-y-8 pt-6">
    <div class="flex-[3_1_360px]">
        <h1 class="font-display text-[27px] leading-tight font-semibold">{{ __('ui.welcome', ['name' => Str::before(Auth::user()->name, ' ')]) }}</h1>
        <p class="text-muted mt-1">{{ trans_choice('ui.setup_left', $left) }}</p>
        <ol class="border-line mt-6 border-t">
            @foreach($rows as $index => $row)
                <li class="row-line flex items-center gap-4 py-4">
                    <span class="grid size-7 shrink-0 place-items-center rounded-full text-sm {{ $row['done'] ? 'bg-app-deep text-white' : 'border-field border' }}">
                        @if($row['done'])<x-ui.icon name="check" size="16" />@else{{ $index + 1 }}@endif
                    </span>
                    <span class="min-w-0 flex-1"><span class="block font-semibold">{{ $row['title'] }}</span><span class="text-muted block text-[13.5px]">{{ $row['text'] }}</span></span>
                    @unless($row['done'])
                        @if(isset($row['href']))
                            <x-ui.button :variant="$index === $next ? 'main' : 'line'" :href="$row['href']" wire:navigate>{{ $row['action'] }}</x-ui.button>
                        @else
                            <x-ui.button :variant="$index === $next ? 'main' : 'line'" :disabled="is_null($row['modal'])" x-on:click="Livewire.dispatch('openModal', { component: '{{ $row['modal'] }}' })">{{ $row['action'] }}</x-ui.button>
                        @endif
                    @endunless
                </li>
            @endforeach
        </ol>
    </div>
    <img src="{{ asset('images/mascot/clockobot-asleep.svg') }}" alt="" width="300" height="295" class="mx-auto flex-[0_1_300px]">
</div>
