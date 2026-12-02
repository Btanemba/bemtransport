<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SetPasswordInvitation extends Notification
{
    use Queueable;

    public function __construct(public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = route('backpack.auth.password.reset.token', $this->token)
            . '?email=' . urlencode($notifiable->getEmailForPasswordReset());

        return (new MailMessage)
            ->subject("You're invited to BEM Transport — set up your account")
            ->view('emails.set-password-invitation', [
                'name' => $notifiable->name,
                'url' => $url,
                'expiresInMinutes' => config('auth.passwords.' . config('backpack.base.passwords') . '.expire'),
            ]);
    }
}
