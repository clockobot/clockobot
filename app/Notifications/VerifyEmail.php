<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmail extends BaseVerifyEmail
{
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.verify_subject'))
            ->view('emails.message', [
                'title' => __('mail.verify_title'),
                'name' => $notifiable->name,
                'body' => __('mail.verify_body'),
                'action' => __('mail.verify_action'),
                'url' => $this->verificationUrl($notifiable),
                'note' => __('mail.verify_note', ['minutes' => config('auth.verification.expire', 60)]),
            ]);
    }
}
