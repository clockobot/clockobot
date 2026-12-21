@props(['entry'])

@if($entry->canBeManagedBy(Auth::user()))
    <x-ui.menu :label="__('ui.actions_for', ['name' => $entry->description ?: $entry->project?->title])">
        <x-ui.menu-item icon="play" x-on:click="Livewire.dispatch('startAutoTimer', { client_id: {{ $entry->client_id }}, project_id: {{ $entry->project_id }}, work_type_id: {{ $entry->work_type_id }}, description: {{ Js::from($entry->description) }} })">{{ __('ui.resume') }}</x-ui.menu-item>
        <x-ui.menu-item icon="edit" x-on:click="Livewire.dispatch('openModal', { component: 'modals.time-entries.edit-time-entry-modal', arguments: { id: {{ $entry->id }} } })">{{ __('timer.modify') }}</x-ui.menu-item>
        <x-ui.menu-item icon="trash" danger x-on:click="Livewire.dispatch('deleteTimeEntry', { id: {{ $entry->id }} })">{{ __('timer.delete') }}</x-ui.menu-item>
    </x-ui.menu>
@endif
