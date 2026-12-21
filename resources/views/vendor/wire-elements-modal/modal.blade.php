<div>
    @isset($jsPath)
        <script>{!! file_get_contents($jsPath) !!}</script>
    @endisset

    <div
        x-data="LivewireUIModal()"
        x-on:close.stop="setShowPropertyTo(false)"
        x-on:keydown.escape.window="show && closeModalOnEscape()"
        x-show="show"
        x-cloak
        class="fixed inset-0 z-40 overflow-y-auto"
    >
        <div x-show="show" x-transition.opacity x-on:click="closeModalOnClickAway()" class="fixed inset-0 bg-[#171f26]/45 dark:bg-black/60"></div>

        <div class="pointer-events-none relative flex min-h-full items-end justify-center sm:items-center sm:p-6">
            <div
                x-show="show && showActiveComponent"
                x-transition:enter="transition duration-200 ease-out"
                x-transition:enter-start="translate-y-4 opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-trap.noscroll.inert="show && showActiveComponent"
                role="dialog"
                aria-modal="true"
                id="modal-container"
                class="bg-bg pointer-events-auto w-full overflow-hidden rounded-t-2xl shadow-xl sm:max-w-[520px] sm:rounded-2xl"
            >
                @foreach($components as $id => $component)
                    <div x-show.immediate="activeComponent == '{{ $id }}'" x-ref="{{ $id }}" wire:key="{{ $id }}">
                        @livewire($component['name'], $component['arguments'], key($id))
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
