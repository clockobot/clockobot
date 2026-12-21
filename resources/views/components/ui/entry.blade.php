@props(['entry'])

{{-- Description first, project and client underneath, the way every list of entries reads. --}}
<div class="font-semibold">{{ $entry->description ?: $entry->project?->title ?: __('timer.no_description') }}</div>
<div class="text-muted text-[13.5px]">{{ collect([$entry->client?->name, $entry->project?->title, $entry->billable ? null : __('ui.non_billable')])->filter()->implode(', ') }}</div>
