<x-ui.dialog :title="__('timer.add_client')" submit="addClient">
    <x-ui.field name="name" :label="__('timer.client_name')" wire:model="name" required autofocus />
    <x-ui.field name="contact_name" :label="__('timer.contact_name')" wire:model="contact_name" />
    <x-ui.field name="contact_email" type="email" :label="__('timer.contact_email')" wire:model="contact_email" />
    <x-ui.field name="contact_phone" type="tel" :label="__('timer.contact_phone')" wire:model="contact_phone" />
</x-ui.dialog>
