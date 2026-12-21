<x-guest-layout>
    <h1 class="font-display text-[27px] leading-tight font-semibold">{{ __('ui.verify_title') }}</h1>
    <p class="text-muted text-pretty">{{ __('ui.verify_intro', ['email' => Auth::user()->email]) }}</p>
    <p class="text-muted">{{ __('ui.check_spam') }}</p>

    @if(session('status') === 'verification-link-sent')
        <p role="status" class="bg-soft text-link flex min-h-11 items-center justify-center gap-2 rounded-[9px] text-sm font-semibold"><x-ui.icon name="check" />{{ __('ui.link_resent') }}</p>
    @else
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-ui.button type="submit" class="!min-h-11 w-full">{{ __('timer.resend_verification') }}</x-ui.button>
        </form>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="text-muted text-sm">
        @csrf
        {{ __('ui.wrong_address') }} <button type="submit" class="text-link font-semibold hover:underline">{{ __('timer.logout') }}</button>
    </form>
</x-guest-layout>
