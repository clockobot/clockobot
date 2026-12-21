@props(['icon', 'href' => null, 'danger' => false, 'disabled' => null])

@if($danger)
    <div role="separator" class="bg-line my-1.5 h-px"></div>
@endif

@if($disabled)
    <button type="button" role="menuitem" aria-disabled="true" x-on:click.stop class="text-muted flex w-full cursor-not-allowed items-start gap-[11px] rounded-lg px-3 py-2.5 text-left text-[14.5px] font-medium">
        <x-ui.icon :name="$icon" />
        <span>{{ $slot }}<span class="block text-[13px] leading-snug font-normal">{{ $disabled }}</span></span>
    </button>
@elseif($href)
    <a href="{{ $href }}" role="menuitem" {{ $attributes->merge(['class' => 'menu-item']) }}><x-ui.icon :name="$icon" />{{ $slot }}</a>
@else
    <button type="button" role="menuitem" {{ $attributes->merge(['class' => 'menu-item'.($danger ? ' !text-warn' : '')]) }}><x-ui.icon :name="$icon" />{{ $slot }}</button>
@endif
