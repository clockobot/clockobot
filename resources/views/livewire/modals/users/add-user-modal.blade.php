<x-ui.dialog :title="__('ui.invite')" submit="addUser">
    <x-ui.field name="name" :label="__('timer.name')" wire:model="name" required autofocus />
    <x-ui.field name="email" type="email" :label="__('timer.email')" :hint="__('ui.invite_hint')" wire:model="email" required />
    <x-ui.field name="locale" type="select" :label="__('timer.language')" wire:model="locale" required>
        <option value="">{{ __('timer.choose') }}</option>
        <option value="en">{{ __('timer.english') }}</option>
        <option value="fr">{{ __('timer.french') }}</option>
        <option value="de">{{ __('timer.german') }}</option>
        <option value="es">{{ __('timer.spanish') }}</option>
    </x-ui.field>
    <x-ui.checkbox :label="__('timer.is_admin')" wire:model="is_admin" />
    <x-slot:action>{{ __('ui.send_invitation') }}</x-slot:action>
</x-ui.dialog>
