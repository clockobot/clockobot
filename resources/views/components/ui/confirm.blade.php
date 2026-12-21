@props(['title', 'action', 'button'])

<div class="flex flex-col gap-3.5 p-5 sm:p-7">
    <img src="{{ asset('images/mascot/head-worried.svg') }}" alt="" width="72" height="60">
    <h2 class="font-display text-[19px] font-semibold">{{ $title }}</h2>
    <p class="text-muted">{{ $slot }} {{ __('ui.irreversible') }}</p>
    <div class="mt-4 flex justify-end gap-2.5">
        <x-ui.button wire:click="$dispatch('closeModal')">{{ __('timer.cancel') }}</x-ui.button>
        <x-ui.button variant="red" wire:click="{{ $action }}" wire:loading.attr="disabled">{{ $button }}</x-ui.button>
    </div>
</div>
