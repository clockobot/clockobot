{{-- Phone navigation: the four daily pages, everything else lives behind "More". --}}
<div x-data="{ more: false }" x-on:keydown.escape.window="more = false" class="md:hidden">
    <div x-cloak x-show="more" x-transition.opacity x-on:click="more = false" class="fixed inset-0 z-20 bg-black/40"></div>

    <div x-cloak x-show="more" x-trap="more" x-transition class="border-line bg-bg fixed inset-x-0 bottom-[calc(66px+env(safe-area-inset-bottom))] z-30 rounded-t-2xl border-t px-5 py-4">
        <a href="{{ route('settings.index') }}" wire:navigate class="nav-link min-h-14">
            <x-ui.avatar :user="Auth::user()" size="38" />
            <span><span class="block font-semibold">{{ Auth::user()->name }}</span><span class="text-muted block text-[13px]">{{ __('timer.settings') }}</span></span>
        </a>
        <a href="{{ route('clients.index') }}" wire:navigate class="nav-link min-h-12"><x-ui.icon name="client" size="20" />{{ __('timer.clients') }}</a>
        <a href="{{ route('work_types.index') }}" wire:navigate class="nav-link min-h-12"><x-ui.icon name="tag" size="20" />{{ __('timer.work_types') }}</a>
        @if(Auth::user()->is_admin)
            <a href="{{ route('users.index') }}" wire:navigate class="nav-link min-h-12"><x-ui.icon name="users" size="20" />{{ __('timer.users') }}</a>
        @endif
        <button type="button" x-on:click="$store.theme.toggle()" class="nav-link min-h-12"><x-ui.icon name="theme" size="20" /><span x-text="$store.theme.value === 'dark' ? {{ Js::from(__('timer.theme_light')) }} : {{ Js::from(__('timer.theme_dark')) }}"></span></button>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link min-h-12"><x-ui.icon name="logout" size="20" />{{ __('timer.logout') }}</button>
        </form>
    </div>

    <nav aria-label="{{ __('ui.main_nav') }}" class="border-line bg-bg fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 border-t px-2 pt-1.5 pb-[calc(8px+env(safe-area-inset-bottom))]">
        @foreach([['dashboard', 'today', __('timer.dashboard')], ['time_entries.index', 'list', __('timer.time_entries')], ['projects.index', 'project', __('timer.projects')], ['reporting.index', 'report', __('timer.reporting')]] as [$route, $icon, $label])
            <a href="{{ route($route) }}" wire:navigate @if(request()->routeIs($route)) aria-current="page" @endif class="text-muted aria-[current=page]:text-link flex min-h-12 flex-col items-center justify-center gap-0.5 text-xs aria-[current=page]:font-semibold">
                <x-ui.icon :name="$icon" size="21" />{{ $label }}
            </a>
        @endforeach
        <button type="button" x-on:click="more = !more" :aria-expanded="more" class="text-muted flex min-h-12 flex-col items-center justify-center gap-0.5 text-xs">
            <x-ui.icon name="more" size="21" />{{ __('ui.more') }}
        </button>
    </nav>
</div>
