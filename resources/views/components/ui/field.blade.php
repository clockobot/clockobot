@props(['name', 'label', 'type' => 'text', 'hint' => null, 'id' => null])

@php
    $id ??= 'field-'.str_replace('.', '-', $name);
    $error = $errors->first($name);
    $described = trim(($hint ? $id.'-hint ' : '').($error ? $id.'-error' : ''));
@endphp

<div class="flex min-w-0 flex-col gap-1.5">
    <label for="{{ $id }}" class="text-sm font-medium">{{ $label }}</label>

    @if($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="3" @if($described) aria-describedby="{{ $described }}" @endif @if($error) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'input'.($error ? ' border-warn' : '')]) }}></textarea>
    @elseif($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @if($described) aria-describedby="{{ $described }}" @endif @if($error) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'input'.($error ? ' border-warn' : '')]) }}>{{ $slot }}</select>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @if($described) aria-describedby="{{ $described }}" @endif @if($error) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'input'.($error ? ' border-warn' : '')]) }}>
    @endif

    @if($hint)
        <p id="{{ $id }}-hint" class="text-muted text-[13px]">{{ $hint }}</p>
    @endif
    @if($error)
        <p id="{{ $id }}-error" class="text-warn text-[13px] font-medium">{{ $error }}</p>
    @endif
</div>
