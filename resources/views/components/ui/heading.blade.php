@props(['title', 'intro' => null])

<header class="flex flex-wrap items-center justify-between gap-4">
    <div class="min-w-0">
        <h1 class="font-display text-[22px] leading-tight font-semibold tracking-[-.012em] md:text-[27px]">{{ $title }}</h1>
        @if($intro)
            <p class="text-muted mt-1">{{ $intro }}</p>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2.5">{{ $slot }}</div>
    @endif
</header>
