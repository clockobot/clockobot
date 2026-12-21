<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <x-ui.head />
    </head>

    <body>
        <div class="flex min-h-screen flex-wrap gap-4 p-4">
            <section class="bg-soft hidden min-w-0 flex-[1_1_340px] flex-col gap-6 rounded-[20px] px-8 pt-7 pb-8 md:flex">
                <x-ui.logo class="w-32" />
                <div class="m-auto flex flex-col items-center gap-6 pb-7">
                    <div class="relative h-[255px] w-[260px]" x-data="{ now: new Date() }" x-init="setInterval(() => now = new Date(), 15000)">
                        <img src="{{ asset('images/mascot/clockobot-clock.svg') }}" alt="" class="absolute inset-0 size-full">
                        <svg aria-hidden="true" viewBox="-4 -4 330 324" class="absolute inset-0 size-full" fill="none" stroke="#13201F" stroke-linecap="round">
                            <path d="M47.5 167.5V157" stroke-width="3.4" :transform="`rotate(${(now.getHours() % 12) * 30 + now.getMinutes() / 2} 47.5 167.5)`"/>
                            <path d="M47.5 167.5V151.5" stroke-width="2.4" :transform="`rotate(${now.getMinutes() * 6} 47.5 167.5)`"/>
                            <circle cx="47.5" cy="167.5" r="2.6" fill="#D14B34" stroke-width="1"/>
                        </svg>
                    </div>
                    <div class="max-w-[380px] text-center">
                        <p class="font-display mb-2 text-2xl leading-tight font-semibold tracking-[-.01em] text-balance">{{ __('ui.tagline') }}</p>
                        <p class="text-muted text-pretty">{{ __('ui.tagline_intro') }}</p>
                    </div>
                </div>
            </section>

            <section class="flex min-w-0 flex-[1_1_340px] flex-col justify-center px-2 py-8 md:px-6">
                <div class="mx-auto flex w-full max-w-[336px] flex-col gap-[18px]">
                    <div class="mb-4 flex items-center gap-2.5 md:hidden">
                        <img src="{{ asset('images/mascot/head.svg') }}" alt="" width="40" height="33">
                        <x-ui.logo />
                    </div>
                    {{ $slot }}
                </div>
            </section>
        </div>
    </body>
</html>
