<div class="contents">
    <x-ui.heading :title="__('timer.projects')">
        <x-ui.button variant="main" x-on:click="Livewire.dispatch('openModal', { component: 'modals.projects.add-project-modal' })">{{ __('timer.add_project') }}</x-ui.button>
    </x-ui.heading>

    <div class="flex flex-wrap gap-2.5">
        <x-ui.search :label="__('timer.search_project')" />
        <select wire:model.live="client_id" aria-label="{{ __('timer.client') }}" class="chip">
            <option value="">{{ __('ui.all_clients') }}</option>
            @foreach($this->clients as $client)
                <option value="{{ $client->id }}">{{ $client->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="sort" aria-label="{{ __('ui.sort') }}" class="chip">
            <option value="title">{{ __('ui.sort_title') }}</option>
            <option value="deadline">{{ __('ui.sort_deadline') }}</option>
        </select>
    </div>

    @if($this->projects->isEmpty())
        <x-ui.empty :title="__('ui.no_project_found')">{{ $query !== '' || $client_id !== '' ? __('ui.try_other_filters') : __('timer.projects_intro') }}</x-ui.empty>
    @else
        <table class="tbl">
            <thead class="max-md:sr-only">
                <tr>
                    <th scope="col" class="w-[34%]">{{ __('timer.project') }}</th>
                    <th scope="col" class="w-[28%]">{{ __('ui.used') }}</th>
                    <th scope="col" class="num">{{ __('ui.hours') }}</th>
                    <th scope="col" class="num max-md:hidden">{{ __('timer.deadline') }}</th>
                    <th scope="col" class="w-12"><span class="sr-only">{{ __('ui.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach($this->projects as $project)
                    @php $percent = $project->hours_consumption(); $over = $percent > 100; $hours = round($project->trackedMinutes() / 60, 1); @endphp
                    <tr wire:key="project-{{ $project->id }}">
                        <th scope="row">
                            <a href="{{ route('projects.show', $project->id) }}" wire:navigate class="font-semibold hover:underline">{{ $project->title }}</a>
                            <div class="text-muted text-[13.5px]">{{ $project->client->name }}</div>
                            @if($project->hour_estimate)<x-ui.bar :percent="$percent" class="mt-2 md:hidden" :aria-label="$project->title" />@endif
                        </th>
                        <td class="max-md:hidden">
                            @if($project->hour_estimate)
                                <div class="flex items-center gap-3.5">
                                    <x-ui.bar :percent="$percent" class="flex-1" :aria-label="$project->title" />
                                    <span class="w-12 text-right whitespace-nowrap {{ $over ? 'text-warn font-semibold' : 'text-muted' }}">{{ round($percent) }} %</span>
                                </div>
                            @else
                                <span class="text-muted">{{ __('timer.non_estimated') }}</span>
                            @endif
                        </td>
                        <td class="num">{{ $hours }} h @if($project->hour_estimate)<span class="text-muted">/ {{ (float) $project->hour_estimate }} h</span>@endif</td>
                        <td class="num max-md:hidden {{ $project->deadline?->isPast() && ! $project->deadline->isToday() ? 'text-warn font-semibold' : 'text-muted' }}">{{ $project->deadline?->isoFormat($project->deadline->isCurrentYear() ? 'D MMMM' : 'D MMM YYYY') }}</td>
                        <td class="num">
                            <x-ui.menu :label="__('ui.actions_for', ['name' => $project->title])">
                                <x-ui.menu-item icon="project" :href="route('projects.show', $project->id)" wire:navigate>{{ __('ui.see_project') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="edit" x-on:click="Livewire.dispatch('openModal', { component: 'modals.projects.edit-project-modal', arguments: { id: {{ $project->id }} } })">{{ __('timer.modify') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="download" :href="route('projects.export', $project->id)">{{ __('ui.export_hours') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="trash" danger x-on:click="Livewire.dispatch('openModal', { component: 'modals.projects.delete-project-modal', arguments: { id: {{ $project->id }} } })">{{ __('timer.delete') }}</x-ui.menu-item>
                            </x-ui.menu>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{ $this->projects->links() }}
</div>
