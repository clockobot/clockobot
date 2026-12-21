<?php

namespace App\Livewire\Modals\Users;

use App\Livewire\Concerns\RequiresAdmin;
use App\Models\User;
use App\Notifications\Invitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use LivewireUI\Modal\ModalComponent;

class AddUserModal extends ModalComponent
{
    use RequiresAdmin;

    public $name;

    public $email;

    public $locale;

    public bool $is_admin = false;

    public function rules()
    {
        return [
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255|unique:users',
            'locale' => 'required|in:en,fr,es,de',
            'is_admin' => 'boolean',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('validation.name_required'),
            'name.max' => __('validation.name_max'),
            'email.required' => __('validation.email_required'),
            'email.unique' => __('ui.email_taken'),
            'email.email' => __('validation.email_valid'),
            'locale.required' => __('validation.locale_required'),
            'locale.in' => __('validation.locale_in'),
            'is_admin.boolean' => __('validation.is_admin_boolean'),
        ];
    }

    public function addUser()
    {
        $this->validate();

        $user = new User([
            'name' => $this->name,
            'email' => $this->email,
            'locale' => $this->locale,
            'is_admin' => $this->is_admin,
            'password' => Hash::make(Str::random(40)), // replaced when the invitation is accepted
        ]);

        $user->save();

        $this->dispatch('refreshUsersList');
        $this->closeModal();

        $status = Password::broker('invitations')->sendResetLink(
            ['email' => $this->email],
            fn (User $user, string $token) => $user->notify(new Invitation($token, Auth::user()))
        );

        if ($status === Password::RESET_LINK_SENT) {
            $this->dispatch('notify', ['type' => 'success', 'message' => __('notifications.user_add_success')]);
        } else {
            $this->dispatch('notify', ['type' => 'error', 'message' => __('notifications.user_add_error')]);
        }

    }

    public function render()
    {
        return view('livewire.modals.users.add-user-modal');
    }
}
