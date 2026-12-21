@props(['title', 'submit' => null])

<form @if($submit) wire:submit="{{ $submit }}" @else x-on:submit.prevent @endif>
    <div class="flex items-center justify-between pt-4 pr-3.5 pb-1.5 pl-5 sm:pl-7">
        <h2 class="font-display text-[19px] font-semibold">{{ $title }}</h2>
        <button type="button" wire:click="$dispatch('closeModal')" aria-label="{{ __('ui.close') }}" class="text-muted hover:bg-track grid size-10 place-items-center rounded-[9px]">
            <x-ui.icon name="close" />
        </button>
    </div>

    <div class="flex flex-col gap-4 px-5 pt-3 pb-5 sm:px-7">{{ $slot }}</div>

    <div class="border-line flex flex-wrap items-center justify-between gap-2.5 border-t px-5 py-3.5 sm:px-7">
        <div>{{ $aside ?? '' }}</div>
        <div class="flex gap-2.5">
            <x-ui.button wire:click="$dispatch('closeModal')">{{ __('timer.cancel') }}</x-ui.button>
            <x-ui.button type="submit" variant="main" wire:loading.attr="disabled">{{ $action ?? __('timer.save') }}</x-ui.button>
        </div>
    </div>
</form>
