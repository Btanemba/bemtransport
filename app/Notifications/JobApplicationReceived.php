<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

class JobApplicationReceived extends Notification
{
    use Queueable;

    public function __construct(
        public JobApplication $application,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $application = $this->application->loadMissing('jobPosting');

        $message = (new MailMessage)
            ->subject('New job application — ' . $application->jobPosting->title)
            ->replyTo($application->email, $application->name)
            ->view('emails.job-application-received', [
                'application' => $application,
                'jobPosting' => $application->jobPosting,
                'url' => backpack_url('job-application/' . $application->getKey() . '/show'),
            ]);

        if ($application->cv_path && Storage::disk('local')->exists($application->cv_path)) {
            $message->attach(Storage::disk('local')->path($application->cv_path), [
                'as' => 'CV - ' . $application->name . '.' . pathinfo($application->cv_path, PATHINFO_EXTENSION),
            ]);
        }

        return $message;
    }
}
