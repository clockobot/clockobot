@php [$first, $last] = $this->hours; $span = $last - $first; @endphp
@for($hour = $first; $hour <= $last; $hour += 2)
    @php $left = ($hour - $first) / $span * 100; $index = ($hour - $first) / 2; @endphp
    <span class="absolute text-[13px] {{ $index % 2 ? 'hour-odd' : '' }}" style="left:{{ round($left, 2) }}%;{{ $offset ?? '' }}transform:translateX({{ $left == 0 ? '0' : ($left >= 100 ? '-100%' : '-50%') }})">{{ $hour }}:00</span>
@endfor
