<div class="flex items-center gap-4">
    @if($photo && $photo->isPreviewable() && ! $errors->has('photo'))
        <img src="{{ $photo->temporaryUrl() }}" alt="" width="64" height="64" class="size-16 rounded-full object-cover">
    @else
        <x-ui.avatar :user="$user" size="64" />
    @endif
    <div>
        <label class="btn btn-line cursor-pointer focus-within:outline-2" wire:loading.class="opacity-60" wire:target="photo">
            {{ $user->avatar ? __('ui.change_photo') : __('ui.add_photo') }}
            <input type="file" wire:model="photo" accept="image/*" class="sr-only">
        </label>
        @error('photo')<p class="text-warn mt-1.5 text-[13px] font-medium">{{ $message }}</p>@enderror
    </div>
</div>
