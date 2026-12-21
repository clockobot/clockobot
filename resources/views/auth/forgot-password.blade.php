<x-guest-layout>
    @if(session('email'))
        <h1 class="font-display text-[27px] font-semibold">{{ __('ui.check_emails') }}</h1>
        <p class="text-muted text-pretty">{{ __('ui.reset_sent', ['email' => session('email'), 'minutes' => config('auth.passwords.users.expire')]) }}</p>
        <p class="text-muted">{{ __('ui.check_spam') }}</p>
    @else
        <h1 class="font-display text-[27px] font-semibold">{{ __('ui.forgotten_title') }}</h1>
        <p class="text-muted text-pretty">{{ __('ui.forgotten_intro') }}</p>

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-[18px]">
            @csrf
            <x-ui.field name="email" type="email" :label="__('timer.email')" :value="old('email')" required autofocus autocomplete="username" />
            <x-ui.button type="submit" variant="main" class="!min-h-11 w-full">{{ __('ui.send_link') }}</x-ui.button>
        </form>
    @endif

    <p class="text-sm"><a href="{{ route('login') }}" class="text-link font-semibold hover:underline">{{ __('ui.back_to_login') }}</a></p>
</x-guest-layout>
