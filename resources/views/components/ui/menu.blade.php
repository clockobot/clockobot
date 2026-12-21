@props(['label'])

<div x-data="menu" class="inline-block" x-on:keydown.escape.stop="open && close(true)" x-on:keydown.arrow-down.prevent="open && move(1)" x-on:keydown.arrow-up.prevent="open && move(-1)" x-on:scroll.window="open && close()">
    <button type="button" x-ref="button" x-on:click="toggle()" :aria-expanded="open" aria-haspopup="menu" aria-label="{{ $label }}" class="text-muted hover:bg-track grid size-10 place-items-center rounded-[9px]">
        <x-ui.icon name="more" />
    </button>
    <div x-cloak x-show="open" x-ref="panel" x-on:click.outside="close()" x-on:click="close()" role="menu" aria-label="{{ $label }}" :style="style" class="border-line bg-bg fixed z-40 w-[232px] rounded-xl border p-1.5 text-left shadow-[0_10px_30px_rgba(23,31,38,.14)]">
        {{ $slot }}
    </div>
</div>
