@php
    $main = [
        ['dashboard', 'today', __('timer.dashboard'), 'dashboard'],
        ['time_entries.index', 'list', __('timer.time_entries'), 'time-entries'],
        ['projects.index', 'project', __('timer.projects'), 'projects'],
        ['reporting.index', 'report', __('timer.reporting'), 'reporting'],
    ];
    $manage = array_filter([
        ['clients.index', 'client', __('timer.clients')],
        ['work_types.index', 'tag', __('timer.work_types')],
        Auth::user()->is_admin ? ['users.index', 'users', __('timer.users')] : null,
    ]);
@endphp

<aside class="border-line bg-side sticky top-0 hidden h-screen w-56 shrink-0 flex-col gap-[22px] overflow-y-auto border-r px-3 pt-[18px] pb-4 md:flex">
    <a href="{{ route('dashboard') }}" wire:navigate aria-label="{{ config('app.name') }}" class="flex items-center gap-[9px] px-2">
        <img :src="$store.timer.running ? '{{ asset('images/mascot/head-running.svg') }}' : '{{ asset('images/mascot/head-asleep.svg') }}'" x-data src="{{ asset('images/mascot/head.svg') }}" alt="" width="36" height="30">
        <x-ui.logo />
    </a>

    <nav aria-label="{{ __('ui.main_nav') }}" class="flex flex-col gap-0.5">
        @foreach($main as [$route, $icon, $label])
            <a href="{{ route($route) }}" wire:navigate wire:current class="nav-link"><x-ui.icon :name="$icon" />{{ $label }}</a>
        @endforeach
    </nav>

    <nav aria-label="{{ __('ui.manage') }}" class="flex flex-col gap-0.5">
        <p class="text-muted px-2.5 pb-1.5 text-[13px]">{{ __('ui.manage') }}</p>
        @foreach($manage as [$route, $icon, $label])
            <a href="{{ route($route) }}" wire:navigate wire:current class="nav-link"><x-ui.icon :name="$icon" />{{ $label }}</a>
        @endforeach
    </nav>

    <div class="border-line mt-auto flex flex-col gap-0.5 border-t pt-3">
        <a href="{{ route('settings.index') }}" wire:navigate wire:current class="nav-link min-h-[46px]">
            <x-ui.avatar :user="Auth::user()" size="30" />
            <span class="min-w-0">
                <span class="text-ink block truncate leading-tight font-semibold">{{ Auth::user()->name }}</span>
                <span class="text-muted block text-[13px] leading-tight font-medium">{{ __('timer.settings') }}</span>
            </span>
        </a>
        <button type="button" x-data x-on:click="$store.theme.toggle()" class="nav-link">
            <x-ui.icon name="theme" />
            <span x-text="$store.theme.value === 'dark' ? {{ Js::from(__('timer.theme_light')) }} : {{ Js::from(__('timer.theme_dark')) }}">{{ __('timer.theme_dark') }}</span>
        </button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link"><x-ui.icon name="logout" />{{ __('timer.logout') }}</button>
        </form>
    </div>
</aside>
