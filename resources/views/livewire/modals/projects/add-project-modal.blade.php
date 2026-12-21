<x-ui.dialog :title="__('timer.add_project')" submit="addProject">
    <x-ui.field name="title" :label="__('timer.project_title')" wire:model="title" required autofocus />
    <x-ui.field name="client_id" type="select" :label="__('timer.client')" wire:model="client_id" required>
        <option value="">{{ __('timer.choose') }}</option>
        @foreach($clients as $client)<option value="{{ $client->id }}">{{ $client->name }}</option>@endforeach
    </x-ui.field>
    <x-ui.field name="description" type="textarea" :label="__('timer.description')" wire:model="description" />
    <div class="grid grid-cols-2 gap-3">
        <x-ui.field name="hour_estimate" type="number" min="0" step="0.5" :label="__('ui.estimate_hours')" wire:model="hour_estimate" />
        <x-ui.field name="deadline" type="date" :label="__('timer.deadline')" wire:model="deadline" />
    </div>
</x-ui.dialog>
