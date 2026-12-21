@props(['label', 'name' => null])

<label class="flex min-h-10 cursor-pointer items-center gap-2.5">
    <input type="checkbox" @if($name) name="{{ $name }}" @endif {{ $attributes->merge(['class' => 'accent-app-deep size-[18px] shrink-0']) }}>
    <span>{{ $label }}</span>
</label>
