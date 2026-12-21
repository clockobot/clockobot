<x-ui.dialog :title="$title" submit="save">
    <x-ui.field name="description" :label="__('timer.description')" wire:model="description" autofocus />

    <div class="grid grid-cols-2 gap-3">
        <x-ui.field name="project_id" type="select" :label="__('timer.project')" wire:model="project_id" required>
            <option value="">{{ __('timer.choose') }}</option>
            @foreach($this->projects->groupBy(fn ($project) => $project->client?->name)->sortKeys() as $client => $projects)
                <optgroup label="{{ $client }}">
                    @foreach($projects as $project)<option value="{{ $project->id }}">{{ $project->title }}</option>@endforeach
                </optgroup>
            @endforeach
        </x-ui.field>
        <x-ui.field name="work_type_id" type="select" :label="__('timer.work_type')" wire:model="work_type_id" required>
            <option value="">{{ __('timer.choose') }}</option>
            @foreach($this->workTypes as $type)<option value="{{ $type->id }}">{{ $type->title }}</option>@endforeach
        </x-ui.field>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
        <div class="max-sm:col-span-2"><x-ui.field name="date" type="date" :label="__('ui.date')" wire:model.live="date" required /></div>
        <x-ui.field name="start_time" type="time" :label="__('timer.start')" wire:model.live="start_time" required />
        <x-ui.field name="end_time" type="time" :label="$days ? __('ui.end_next_day', ['days' => $days]) : __('timer.end')" wire:model.live="end_time" required />
    </div>

    <div class="flex items-center justify-between gap-4">
        <x-ui.checkbox :label="__('timer.billable')" wire:model="billable" />
        <output class="font-display text-xl font-semibold">{{ $this->duration }}</output>
    </div>

    <x-ui.field name="link" type="url" :label="__('timer.ticket_link')" placeholder="https://" wire:model="link" />

    @if(Auth::user()->is_admin && ! $this instanceof App\Livewire\Modals\TimeEntries\StopTimeModal)
        <x-ui.field name="user_id" type="select" :label="__('timer.user')" wire:model="user_id">
            @foreach($this->users as $user)<option value="{{ $user->id }}">{{ $user->name }}</option>@endforeach
        </x-ui.field>
    @endif

    @if($canDelete ?? false)
        <x-slot:aside><x-ui.button variant="text" class="!text-warn" wire:click="delete">{{ __('timer.delete') }}</x-ui.button></x-slot:aside>
    @endif
</x-ui.dialog>
