<form wire:submit="save" class="contents">
    <x-ui.heading :title="__('timer.settings')">
        <x-ui.button type="submit" variant="main" wire:loading.attr="disabled" wire:target="save">{{ __('timer.save') }}</x-ui.button>
    </x-ui.heading>

    @php $section = 'border-line flex flex-wrap gap-x-12 gap-y-4 border-t pt-6'; $side = 'max-w-[280px] flex-[1_1_200px]'; $main = 'flex max-w-[460px] flex-[2_1_320px] flex-col gap-4'; @endphp

    <section class="{{ $section }}">
        <div class="{{ $side }}"><h2 class="font-display text-[17px] font-semibold">{{ __('ui.you') }}</h2><p class="text-muted text-[13.5px]">{{ __('ui.you_intro') }}</p></div>
        <div class="{{ $main }}">
            @livewire('utils.avatar-upload', ['user' => $user])
            <x-ui.field name="name" :label="__('timer.name')" wire:model="name" autocomplete="name" />
            <x-ui.field name="email" type="email" :label="__('timer.email')" wire:model="email" autocomplete="email" />
        </div>
    </section>

    <section class="{{ $section }}">
        <div class="{{ $side }}"><h2 class="font-display text-[17px] font-semibold">{{ __('ui.interface') }}</h2><p class="text-muted text-[13.5px]">{{ __('ui.interface_intro') }}</p></div>
        <div class="{{ $main }}">
            <x-ui.field name="locale" type="select" :label="__('timer.language')" wire:model="locale">
                <option value="en">{{ __('timer.english') }}</option>
                <option value="fr">{{ __('timer.french') }}</option>
                <option value="de">{{ __('timer.german') }}</option>
                <option value="es">{{ __('timer.spanish') }}</option>
            </x-ui.field>
            <fieldset x-data class="flex gap-2.5">
                <legend class="sr-only">{{ __('ui.theme') }}</legend>
                @foreach(['light' => __('ui.light'), 'dark' => __('ui.dark')] as $value => $label)
                    <label class="flex min-h-11 flex-1 cursor-pointer items-center gap-2.5 rounded-[9px] border px-3.5" :class="$store.theme.value === '{{ $value }}' ? 'border-app-deep ring-app-deep ring-[.5px]' : 'border-field'">
                        <input type="radio" name="theme" value="{{ $value }}" :checked="$store.theme.value === '{{ $value }}'" x-on:change="$store.theme.set('{{ $value }}')" class="accent-app-deep size-[17px]">{{ $label }}
                    </label>
                @endforeach
            </fieldset>
        </div>
    </section>

    <section class="{{ $section }}">
        <div class="{{ $side }}"><h2 class="font-display text-[17px] font-semibold">{{ __('timer.password') }}</h2><p class="text-muted text-[13.5px]">{{ __('ui.password_intro') }}</p></div>
        <div class="{{ $main }}">
            <x-ui.field name="current_password" type="password" :label="__('ui.current_password')" wire:model="current_password" autocomplete="current-password" />
            <x-ui.field name="password" type="password" :label="__('ui.new_password')" :hint="__('ui.password_hint')" wire:model="password" autocomplete="new-password" />
        </div>
    </section>
</form>
