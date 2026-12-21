<x-guest-layout>
    <h1 class="font-display text-[27px] leading-tight font-semibold">{{ __('ui.confirm_password_title') }}</h1>
    <p class="text-muted">{{ __('ui.confirm_password_intro') }}</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="flex flex-col gap-[18px]">
        @csrf
        <x-ui.field name="password" type="password" :label="__('timer.password')" required autofocus autocomplete="current-password" />
        <x-ui.button type="submit" variant="main" class="!min-h-11 w-full">{{ __('timer.confirm') }}</x-ui.button>
    </form>
</x-guest-layout>
