@props(['percent', 'height' => 5])

@php
    $color = $percent > 100 ? 'bg-alert' : ($percent >= 90 ? 'bg-app-deep' : 'bg-app');
@endphp

<div role="progressbar" aria-valuenow="{{ round($percent) }}" aria-valuemin="0" aria-valuemax="100" {{ $attributes->merge(['class' => 'bg-track overflow-hidden rounded-full']) }} style="height:{{ $height }}px">
    <div class="h-full rounded-full {{ $color }}" style="width:{{ min(100, max(0, $percent)) }}%"></div>
</div>
