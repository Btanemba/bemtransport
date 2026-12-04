<?php

namespace App\Notifications;

use App\Models\Person;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public string $status,
        public ?string $note = null,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subjects = [
            Person::STATUS_APPROVED => 'Your BEM Transport account has been approved',
            Person::STATUS_MORE_INFO => 'BEM Transport — more information needed for your account',
            Person::STATUS_VISIT_OFFICE => 'BEM Transport — please visit our office',
            Person::STATUS_REJECTED => 'BEM Transport — update on your account application',
            Person::STATUS_PENDING => 'BEM Transport — your account is under review',
        ];

        return (new MailMessage)
            ->subject($subjects[$this->status] ?? 'BEM Transport — your account status has changed')
            ->view('emails.account-status-updated', [
                'name' => $notifiable->name,
                'status' => $this->status,
                'statusLabel' => Person::STATUSES[$this->status] ?? ucfirst($this->status),
                'note' => $this->note,
                'url' => $this->status === Person::STATUS_MORE_INFO
                    ? route('person.my-profile')
                    : route('backpack.dashboard'),
            ]);
    }
}
