<x-guest-layout>
    <h1 class="font-display text-[27px] font-semibold">{{ __('timer.create_account') }}</h1>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-[18px]">
        @csrf
        <x-ui.field name="name" :label="__('timer.name')" :value="old('name')" required autofocus autocomplete="name" />
        <x-ui.field name="email" type="email" :label="__('timer.email')" :value="old('email')" required autocomplete="username" />
        <x-ui.field name="password" type="password" :label="__('timer.password')" :hint="__('ui.password_hint')" required autocomplete="new-password" />
        <x-ui.field name="password_confirmation" type="password" :label="__('timer.confirm_password')" required autocomplete="new-password" />
        <x-ui.button type="submit" variant="main" class="!min-h-11 w-full">{{ __('timer.create_account') }}</x-ui.button>
    </form>

    <p class="text-muted text-sm">{{ __('ui.has_account') }} <a href="{{ route('login') }}" class="text-link font-semibold hover:underline">{{ __('timer.login') }}</a></p>
</x-guest-layout>
