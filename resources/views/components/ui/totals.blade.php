@props(['totals'])

{{-- The total leads, the billable split reads in the same colours as every bar of the app. --}}
@php
    $share = fn (int $minutes) => $totals->total > 0 ? $minutes / $totals->total * 100 : 0;
@endphp

<div {{ $attributes->merge(['class' => 'bg-side flex flex-col gap-4 rounded-xl px-5 py-4']) }}>
    <dl class="flex flex-wrap items-end gap-x-8 gap-y-3 md:gap-x-12">
        <div class="flex flex-col-reverse max-sm:basis-full">
            <dt class="text-muted">{{ __('ui.in_total') }}</dt>
            <dd class="font-display text-[32px] leading-tight font-semibold tracking-[-.015em] md:text-[40px]">{{ format_minutes($totals->total) }}</dd>
        </div>
        @foreach([[$totals->billable, __('ui.billable_plural'), 'bg-app'], [$totals->free, __('ui.non_billable_plural'), 'bg-free']] as [$minutes, $label, $color])
            <div class="flex flex-col-reverse gap-0.5">
                <dt class="text-muted flex items-center gap-2"><span aria-hidden="true" class="size-2.5 rounded-full {{ $color }}"></span>{{ $label }}</dt>
                <dd class="flex items-baseline gap-2">
                    <span class="font-display text-[22px] leading-tight font-medium md:text-[24px]">{{ format_minutes($minutes) }}</span>
                    <span class="text-muted text-sm">{{ Number::percentage($share($minutes), locale: app()->getLocale()) }}</span>
                </dd>
            </div>
        @endforeach
    </dl>

    <div aria-hidden="true" class="bg-track flex h-2 gap-0.5 overflow-hidden rounded-full">
        <div class="bg-app" style="width:{{ round($share($totals->billable), 1) }}%"></div>
        <div class="bg-free" style="width:{{ round($share($totals->free), 1) }}%"></div>
    </div>
</div>
