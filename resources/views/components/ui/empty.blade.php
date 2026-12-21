@props(['title'])

<div class="flex flex-col items-center gap-4 px-4 py-12 text-center">
    <img src="{{ asset('images/mascot/clockobot-asleep.svg') }}" alt="" width="190" height="186">
    <div>
        <p class="font-display text-[17px] font-semibold">{{ $title }}</p>
        @if($slot->isNotEmpty())
            <p class="text-muted mt-1">{{ $slot }}</p>
        @endif
    </div>
</div>
