@props(['variant' => 'line', 'href' => null])

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-'.$variant]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => 'btn btn-'.$variant]) }}>{{ $slot }}</button>
@endif
