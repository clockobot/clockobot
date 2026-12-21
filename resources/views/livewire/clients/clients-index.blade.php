<div class="contents">
    <x-ui.heading :title="__('timer.clients')">
        <x-ui.button variant="main" x-on:click="Livewire.dispatch('openModal', { component: 'modals.clients.add-client-modal' })">{{ __('timer.add_client') }}</x-ui.button>
    </x-ui.heading>

    <div class="flex"><x-ui.search :label="__('timer.search_client')" /></div>

    @if($this->clients->isEmpty())
        <x-ui.empty :title="__('ui.no_client_found')">{{ $query !== '' ? __('ui.try_other_filters') : __('ui.setup_client') }}</x-ui.empty>
    @else
        <table class="tbl">
            <thead class="max-md:sr-only">
                <tr>
                    <th scope="col">{{ __('timer.client') }}</th>
                    <th scope="col">{{ __('timer.contact') }}</th>
                    <th scope="col">{{ __('timer.email') }}</th>
                    <th scope="col">{{ __('timer.projects') }}</th>
                    <th scope="col" class="w-12"><span class="sr-only">{{ __('ui.actions') }}</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach($this->clients as $client)
                    <tr wire:key="client-{{ $client->id }}">
                        <th scope="row"><span class="font-semibold">{{ $client->name }}</span><span class="text-muted block text-[13.5px] md:hidden">{{ $client->contact_name }}</span></th>
                        <td class="max-md:hidden">{{ $client->contact_name }}@if($client->contact_phone)<span class="text-muted block text-[13.5px]">{{ $client->contact_phone }}</span>@endif</td>
                        <td class="max-md:hidden">@if($client->contact_email)<a href="mailto:{{ $client->contact_email }}" class="text-link hover:underline">{{ $client->contact_email }}</a>@endif</td>
                        <td class="max-md:text-right"><a href="{{ route('projects.index', ['client_id' => $client->id]) }}" wire:navigate class="text-link whitespace-nowrap hover:underline">{{ trans_choice('ui.projects_count', $client->projects_count) }}</a></td>
                        <td class="num">
                            <x-ui.menu :label="__('ui.actions_for', ['name' => $client->name])">
                                <x-ui.menu-item icon="project" :href="route('projects.index', ['client_id' => $client->id])" wire:navigate>{{ __('ui.see_projects') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="edit" x-on:click="Livewire.dispatch('openModal', { component: 'modals.clients.edit-client-modal', arguments: { id: {{ $client->id }} } })">{{ __('timer.modify') }}</x-ui.menu-item>
                                <x-ui.menu-item icon="trash" danger x-on:click="Livewire.dispatch('openModal', { component: 'modals.clients.delete-client-modal', arguments: { id: {{ $client->id }} } })">{{ __('timer.delete') }}</x-ui.menu-item>
                            </x-ui.menu>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{ $this->clients->links() }}
</div>
