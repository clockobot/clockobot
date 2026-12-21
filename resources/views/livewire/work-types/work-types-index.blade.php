<div class="flex max-w-[640px] flex-col gap-[18px]">
    <x-ui.heading :title="__('timer.work_types')" />

    <form wire:submit="addWorkType" class="flex items-start gap-2.5">
        <div class="min-w-0 flex-1"><x-ui.field name="work_type_title" :label="__('ui.new_type')" wire:model="work_type_title" maxlength="120" :placeholder="__('ui.new_type_example')" /></div>
        <x-ui.button type="submit" variant="main" class="mt-[27px] !min-h-[42px]">{{ __('timer.add') }}</x-ui.button>
    </form>

    @if($this->work_types->total() > 10 || $query !== '')
        <div class="flex"><x-ui.search :label="__('timer.search_work_type')" /></div>
    @endif

    <ul>
        @forelse($this->work_types as $type)
            <li wire:key="type-{{ $type->id }}" class="row-line flex min-h-[52px] items-center justify-between gap-3">
                @if($editing === $type->id)
                    <form wire:submit="save" x-on:keydown.escape="$wire.set('editing', null)" class="flex w-full flex-wrap items-center gap-2 py-1.5">
                        <input type="text" wire:model="title" x-init="$el.focus(); $el.select()" maxlength="120" aria-label="{{ __('timer.title') }}" class="input h-10 min-w-0 flex-1 {{ $errors->has('title') ? 'border-warn' : '' }}">
                        <x-ui.button type="submit" variant="dark">{{ __('timer.save') }}</x-ui.button>
                        <x-ui.button variant="text" wire:click="$set('editing', null)">{{ __('timer.cancel') }}</x-ui.button>
                        @error('title')<p class="text-warn w-full text-[13px] font-medium">{{ $message }}</p>@enderror
                    </form>
                @else
                    <span class="min-w-0 truncate">{{ $type->title }}</span>
                    <x-ui.menu :label="__('ui.actions_for', ['name' => $type->title])">
                        <x-ui.menu-item icon="edit" wire:click="edit({{ $type->id }})">{{ __('ui.rename') }}</x-ui.menu-item>
                        <x-ui.menu-item icon="trash" danger x-on:click="Livewire.dispatch('openModal', { component: 'modals.work-types.delete-work-type-modal', arguments: { id: {{ $type->id }} } })">{{ __('timer.delete') }}</x-ui.menu-item>
                    </x-ui.menu>
                @endif
            </li>
        @empty
            <li class="text-muted py-5">{{ $query !== '' ? __('ui.try_other_filters') : __('ui.setup_type') }}</li>
        @endforelse
    </ul>

    {{ $this->work_types->links() }}
</div>
