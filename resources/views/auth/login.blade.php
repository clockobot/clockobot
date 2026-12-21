<x-guest-layout>
    <h1 class="font-display text-[27px] font-semibold">{{ __('timer.login') }}</h1>

    @if(session('status'))<p role="status" class="bg-soft text-link rounded-[9px] px-3.5 py-2.5 text-sm font-medium">{{ session('status') }}</p>@endif

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-[18px]">
        @csrf
        <x-ui.field name="email" type="email" :label="__('timer.email')" :value="old('email')" required autofocus autocomplete="username" />
        <div class="relative">
            <x-ui.field name="password" type="password" :label="__('timer.password')" required autocomplete="current-password" />
            <a href="{{ route('password.request') }}" class="text-link absolute top-0 right-0 text-sm font-medium hover:underline">{{ __('ui.forgotten') }}</a>
        </div>
        <x-ui.checkbox name="remember" :label="__('timer.remember_me')" />
        <x-ui.button type="submit" variant="main" class="!min-h-11 w-full">{{ __('timer.login') }}</x-ui.button>
    </form>

    @if(Route::has('register'))
        <p class="text-muted text-sm">{{ __('ui.no_account') }} <a href="{{ route('register') }}" class="text-link font-semibold hover:underline">{{ __('timer.create_account') }}</a></p>
    @endif
</x-guest-layout>
