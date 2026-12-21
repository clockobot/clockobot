<div class="contents">
    <x-ui.heading :title="__('timer.users')">
        <x-ui.button variant="main" x-on:click="Livewire.dispatch('openModal', { component: 'modals.users.add-user-modal' })">{{ __('ui.invite') }}</x-ui.button>
    </x-ui.heading>

    <div class="flex"><x-ui.search :label="__('timer.search_user')" /></div>

    <table class="tbl">
        <thead class="max-md:sr-only">
            <tr>
                <th scope="col">{{ __('timer.name') }}</th>
                <th scope="col">{{ __('timer.email') }}</th>
                <th scope="col">{{ __('ui.role') }}</th>
                <th scope="col" class="w-12"><span class="sr-only">{{ __('ui.actions') }}</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach($this->users as $user)
                @php $isMe = $user->is(Auth::user()); @endphp
                <tr wire:key="user-{{ $user->id }}">
                    <th scope="row"><span class="flex items-center gap-2.5"><x-ui.avatar :user="$user" /><span class="min-w-0"><span class="block font-semibold">{{ $user->name }}</span><span class="text-muted block truncate text-[13.5px] md:hidden">{{ $user->email }}</span></span></span></th>
                    <td class="text-muted max-md:hidden">{{ $user->email }}</td>
                    <td class="max-md:text-right">{{ $user->is_admin ? __('ui.admin') : __('ui.member') }}</td>
                    <td class="num">
                        <x-ui.menu :label="__('ui.actions_for', ['name' => $user->name])">
                            <x-ui.menu-item icon="list" :href="route('time_entries.index', ['user_id' => $user->id])" wire:navigate>{{ __('ui.see_entries') }}</x-ui.menu-item>
                            @if($isMe)
                                <x-ui.menu-item icon="user" :href="route('settings.index')" wire:navigate>{{ __('ui.your_profile') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="trash" danger :disabled="__('ui.not_your_own')">{{ __('timer.delete') }}</x-ui.menu-item>
                            @else
                                <x-ui.menu-item icon="edit" x-on:click="Livewire.dispatch('openModal', { component: 'modals.users.edit-user-modal', arguments: { id: {{ $user->id }} } })">{{ __('timer.modify') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="trash" danger x-on:click="Livewire.dispatch('openModal', { component: 'modals.users.delete-user-modal', arguments: { id: {{ $user->id }} } })">{{ __('timer.delete') }}</x-ui.menu-item>
                            @endif
                        </x-ui.menu>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $this->users->links() }}
</div>
