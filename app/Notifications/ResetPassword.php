<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPassword extends BaseResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.reset_title'))
            ->view('emails.message', [
                'title' => __('mail.reset_title'),
                'name' => $notifiable->name,
                'body' => __('mail.reset_body'),
                'action' => __('mail.reset_action'),
                'url' => $this->resetUrl($notifiable),
                'note' => __('mail.reset_note', ['minutes' => config('auth.passwords.users.expire')]),
            ]);
    }
}
