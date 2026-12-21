@props(['label', 'model' => 'query'])

<div class="relative min-w-0 flex-[1_1_220px] sm:max-w-80">
    <x-ui.icon name="search" class="text-muted pointer-events-none absolute top-[11px] left-[11px]" />
    <input type="search" wire:model.live.debounce.300ms="{{ $model }}" aria-label="{{ $label }}" placeholder="{{ $label }}" class="input h-10 pl-9 text-sm">
</div>
