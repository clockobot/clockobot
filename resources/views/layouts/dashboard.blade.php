<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <x-ui.head />
    </head>

    <body data-page="{{ request()->route()?->getName() }}">
        <div class="flex min-h-screen">
            @persist('sidebar')
                <x-ui.sidebar />
            @endpersist

            <div class="flex min-w-0 flex-1 flex-col pb-20 md:pb-0">
                @persist('timer')
                    @livewire('timer-trigger')
                @endpersist

                <main class="flex w-full flex-col gap-7 px-5 pt-6 pb-12 md:px-[clamp(20px,3vw,40px)] md:pt-8">
                    @yield('content')
                </main>
            </div>
        </div>

        <x-ui.tabbar />

        @livewire('utils.time-entry-actions')
        @livewire('wire-elements-modal')

        <x-ui.toasts />
    </body>
</html>
