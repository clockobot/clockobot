<x-guest-layout>
    <h1 class="font-display text-[27px] font-semibold">{{ $invitation ? __('mail.invitation_action') : __('ui.new_password') }}</h1>

    <form method="POST" action="{{ $invitation ? route('invitation.store') : route('password.store') }}" class="flex flex-col gap-[18px]">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <x-ui.field name="email" type="email" :label="__('timer.email')" :value="old('email', $request->email)" required autocomplete="username" />
        <x-ui.field name="password" type="password" :label="$invitation ? __('timer.password') : __('ui.new_password')" :hint="__('ui.password_hint')" required autofocus autocomplete="new-password" />
        <x-ui.field name="password_confirmation" type="password" :label="__('timer.confirm_password')" required autocomplete="new-password" />
        <x-ui.button type="submit" variant="main" class="!min-h-11 w-full">{{ $invitation ? __('ui.start') : __('timer.reset_password') }}</x-ui.button>
    </form>
</x-guest-layout>
