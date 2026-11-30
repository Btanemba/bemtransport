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
            ->subject('Set up your BEM Transport password')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('You have been invited to set up your BEM Transport account.')
            ->action('Set password', $url)
            ->line('This link expires in ' . config('auth.passwords.' . config('backpack.base.passwords') . '.expire') . ' minutes.')
            ->line('If you did not expect this invitation, you can ignore this email.');
    }
}
