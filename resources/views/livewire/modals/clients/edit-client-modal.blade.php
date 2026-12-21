<x-ui.dialog :title="__('timer.client')" submit="save">
    <x-ui.field name="name" :label="__('timer.client_name')" wire:model="name" required autofocus />
    <x-ui.field name="contact_name" :label="__('timer.contact_name')" wire:model="contact_name" />
    <x-ui.field name="contact_email" type="email" :label="__('timer.contact_email')" wire:model="contact_email" />
    <x-ui.field name="contact_phone" type="tel" :label="__('timer.contact_phone')" wire:model="contact_phone" />
    <x-slot:aside><x-ui.button variant="text" class="!text-warn" x-on:click="Livewire.dispatch('openModal', { component: 'modals.clients.delete-client-modal', arguments: { id: {{ $client_to_edit->id }} } })">{{ __('timer.delete') }}</x-ui.button></x-slot:aside>
</x-ui.dialog>
