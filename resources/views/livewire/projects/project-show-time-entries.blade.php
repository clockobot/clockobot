@php
    $percent = $project->hours_consumption();
    $minutes = $project->trackedMinutes();
    $splits = array_filter([
        __('ui.by_task') => $this->split('work_type'),
        // Colleagues' hours are for admins only.
        __('ui.by_person') => Auth::user()->is_admin ? $this->split('user') : null,
    ], fn ($rows) => $rows?->isNotEmpty());
@endphp

<div class="contents">
    <a href="{{ route('projects.index') }}" wire:navigate class="text-link -mb-3.5 inline-flex items-center gap-1 self-start text-sm font-semibold hover:underline"><x-ui.icon name="back" size="16" />{{ __('timer.projects') }}</a>

    <x-ui.heading :title="$project->title" :intro="$project->client->name.($project->deadline ? ', '.__('ui.deadline_on', ['date' => $project->deadline->isoFormat('D MMMM YYYY')]) : '')">
        <x-ui.button :href="route('projects.export', $project->id)">{{ __('timer.export') }}</x-ui.button>
        <x-ui.button x-on:click="Livewire.dispatch('openModal', { component: 'modals.projects.edit-project-modal', arguments: { id: {{ $project->id }} } })">{{ __('timer.modify') }}</x-ui.button>
    </x-ui.heading>

    <section class="flex flex-col gap-3">
        <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1.5">
            <p class="flex items-baseline gap-2.5"><span class="font-display text-[40px] leading-none font-medium">{{ format_minutes($minutes) }}</span><span class="text-muted">{{ $project->hour_estimate ? __('ui.tracked_of', ['estimate' => (float) $project->hour_estimate]) : __('ui.tracked') }}</span></p>
            @if($project->hour_estimate)<p class="{{ $percent > 100 ? 'text-warn' : '' }} font-display text-[17px] font-semibold">{{ $project->budgetSummary() }}</p>@endif
        </div>
        @if($project->hour_estimate)<x-ui.bar :percent="$percent" height="8" :aria-label="__('ui.used')" />@endif
    </section>

    @if($project->description)
        <p class="text-muted max-w-[62ch]">{{ $project->description }}</p>
    @endif

    @if($splits)
        <div class="border-line flex flex-wrap gap-x-16 gap-y-8 border-t pt-6">
            @foreach($splits as $title => $rows)
                <section class="flex min-w-0 flex-[1_1_260px] flex-col gap-3.5">
                    <h2 class="font-display text-[17px] font-semibold">{{ $title }}</h2>
                    @foreach($rows as $row)
                        <div class="flex flex-col gap-1.5">
                            <div class="flex justify-between gap-3"><span class="truncate">{{ $row->label }}</span><span class="text-muted whitespace-nowrap">{{ format_minutes($row->minutes) }}</span></div>
                            <div class="bg-track h-1 overflow-hidden rounded-full"><div class="bg-app h-full rounded-full" style="width:{{ round($row->minutes / max(1, $rows->sum('minutes')) * 100) }}%"></div></div>
                        </div>
                    @endforeach
                </section>
            @endforeach
        </div>
    @endif

    <section class="border-line flex flex-col gap-1.5 border-t pt-5">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display text-[17px] font-semibold">{{ __('ui.latest_entries') }}</h2>
            <x-ui.button variant="text" :href="route('time_entries.index', ['project_id' => $project->id, 'user_id' => Auth::user()->is_admin ? '' : Auth::id()])" wire:navigate>{{ __('ui.all_entries') }}</x-ui.button>
        </div>
        <ul class="border-line border-t">
            @forelse($this->entries as $entry)
                <li wire:key="entry-{{ $entry->id }}" class="row-line entry-row flex flex-wrap items-center gap-x-6 py-2">
                    <div class="min-w-0 flex-[999_1_260px]">
                        <div class="font-semibold">{{ $entry->description ?: __('timer.no_description') }}</div>
                        <div class="text-muted text-[13.5px]">{{ $entry->user->name }}@unless($entry->billable), {{ __('ui.non_billable') }}@endunless</div>
                    </div>
                    <div class="flex flex-[1_1_460px] items-center gap-4 max-md:flex-[1_1_100%]">
                        <span class="min-w-0 flex-1 truncate">{{ $entry->work_type->title }}</span>
                        <span class="text-muted w-40 whitespace-nowrap max-md:w-auto">{{ $entry->start->isoFormat('D MMMM, HH:mm') }}</span>
                        <span class="font-display w-20 text-right text-base font-semibold whitespace-nowrap max-md:w-auto">{{ format_minutes($entry->minutes()) }}</span>
                        <div class="w-10"><x-ui.entry-menu :entry="$entry" /></div>
                    </div>
                </li>
            @empty
                <li class="row-line text-muted py-5">{{ __('timer.no_entry') }}</li>
            @endforelse
        </ul>
        {{ $this->entries->links() }}
    </section>
</div>
