@props(['user', 'size' => 32])

@php
    $colors = ['#f9de89', '#8eddb9', '#b9bbf8', '#9bd8f5', '#f6b3d0', '#6ee7b7'];
    $initials = Str::of($user->name)->explode(' ')->filter()->take(2)->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
@endphp

@if($user->avatar)
    <img src="{{ Storage::url($user->avatar) }}" alt="" width="{{ $size }}" height="{{ $size }}" class="shrink-0 rounded-full object-cover" style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span aria-hidden="true" class="inline-grid shrink-0 place-items-center rounded-full font-semibold text-[#171f26]" style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ round($size * .37) }}px;background:{{ $colors[$user->id % count($colors)] }}">{{ $initials }}</span>
@endif
