<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class ManageSettings extends Component
{
    public User $user;

    public string $name = '';

    public string $email = '';

    public ?string $locale = null;

    public string $current_password = '';

    public string $password = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(Auth::id())],
            'locale' => 'required|in:en,fr,es,de',
            // Leaving both fields empty keeps the current password.
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', Password::defaults()],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('validation.name_required'),
            'name.max' => __('validation.name_max', ['max' => 255]),
            'email.required' => __('validation.email_required'),
            'email.email' => __('validation.email_valid'),
            'email.unique' => __('ui.email_taken'),
            'current_password.*' => __('ui.wrong_password'),
            'password.min' => __('ui.password_min'),
        ];
    }

    public function mount(): void
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->locale = $this->user->locale;
    }

    public function save()
    {
        $this->validate();

        $localeChanged = $this->locale !== $this->user->locale;

        $this->user->fill(['name' => $this->name, 'email' => $this->email, 'locale' => $this->locale]);

        if ($this->password !== '') {
            $this->user->password = $this->password;
        }

        // A new address has to be confirmed again when the instance asks for it.
        if ($this->user->isDirty('email') && config('app.verify_email')) {
            $this->user->email_verified_at = null;
        }

        $this->user->save();

        if ($this->user->wasChanged('password')) {
            session()->put('password_hash_'.Auth::getDefaultDriver(), $this->user->getAuthPassword());
        }

        $this->reset('current_password', 'password');

        if ($localeChanged) {
            return redirect()->route('settings.index');
        }

        $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.settings_updated')]);
    }

    public function render()
    {
        return view('livewire.settings.manage-settings');
    }
}
