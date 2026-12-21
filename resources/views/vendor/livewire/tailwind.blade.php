@php
$scrollTo ??= 'body';

$scroll = $scrollTo !== false
    ? "(\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()"
    : '';

$name = $paginator->getPageName();
$arrows = [
    'previous' => ['disabled' => $paginator->onFirstPage(), 'path' => 'M12 5l-5 5 5 5'],
    'next' => ['disabled' => ! $paginator->hasMorePages(), 'path' => 'M8 5l5 5-5 5'],
];
@endphp

<div>
    @if ($paginator->hasPages())
        <nav aria-label="{{ __('pagination.Pagination Navigation') }}" class="flex items-center justify-between gap-4 pt-1">
            <p class="text-muted text-sm">{{ __('ui.page_range', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}</p>

            <div class="-mr-2 flex items-center gap-0.5">
                @foreach ($arrows as $direction => $arrow)
                    @if ($direction === 'next')
                        <div class="hidden items-center gap-0.5 sm:flex">
                            @foreach ($elements as $element)
                                @if (is_string($element))
                                    <span aria-hidden="true" class="text-muted grid h-9 w-7 place-items-center text-sm">…</span>
                                @else
                                    @foreach ($element as $page => $url)
                                        @if ($page === $paginator->currentPage())
                                            <span wire:key="{{ $name }}-{{ $page }}" aria-current="page" class="page bg-soft text-link font-semibold">{{ $page }}</span>
                                        @else
                                            <button wire:key="{{ $name }}-{{ $page }}" type="button" wire:click="gotoPage({{ $page }}, '{{ $name }}')" x-on:click="{{ $scroll }}" aria-label="{{ __('pagination.Go to page :page', ['page' => $page]) }}" class="page text-muted hover:bg-track hover:text-ink">{{ $page }}</button>
                                        @endif
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    @endif

                    <button type="button" wire:click="{{ $direction }}Page('{{ $name }}')" x-on:click="{{ $scroll }}" wire:loading.attr="disabled" aria-label="{{ __('pagination.'.$direction) }}" @disabled($arrow['disabled']) class="page text-ink enabled:hover:bg-track disabled:cursor-default disabled:opacity-30">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $arrow['path'] }}"/></svg>
                    </button>
                @endforeach
            </div>
        </nav>
    @endif
</div>
