<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class Invitation extends Notification
{
    use Queueable;

    public function __construct(public string $token, public User $host) {}

    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(User $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('mail.invitation_subject', ['host' => $this->host->name]))
            ->view('emails.message', [
                'title' => __('mail.invitation_title'),
                'name' => $notifiable->name,
                'body' => __('mail.invitation_body', ['host' => $this->host->name]),
                'action' => __('mail.invitation_action'),
                'url' => route('invitation.show', ['token' => $this->token, 'email' => $notifiable->email]),
                'note' => __('mail.invitation_note', ['host' => $this->host->name, 'days' => config('auth.passwords.invitations.expire') / 1440]),
                'mascot' => true,
            ]);
    }
}
