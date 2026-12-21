<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head><x-ui.head /></head>
    <body>
        <main class="flex min-h-screen flex-col items-center justify-center gap-5 px-6 py-10 text-center">
            <img src="{{ asset('images/mascot/clockobot-worried.svg') }}" alt="" width="260" height="255">
            <h1 class="font-display text-[27px] font-semibold">{{ __('ui.not_found') }}</h1>
            <p class="text-muted">{{ __('ui.not_found_text') }}</p>
            <x-ui.button variant="main" :href="url('/')">{{ __('ui.back_today') }}</x-ui.button>
        </main>
    </body>
</html>
