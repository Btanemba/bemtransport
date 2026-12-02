<?php

namespace App\Providers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function ($user, string $url): MailMessage {
            return (new MailMessage)
                ->subject('Verify your BEM Transport Liberia Limited email address')
                ->view('emails.verify-email', [
                    'name' => $user->name,
                    'url' => $url,
                    'expiresInMinutes' => config('auth')['verification']['expire'] ?? 60,
                ]);
        });

        Event::listen(PasswordReset::class, function (PasswordReset $event): void {
            $user = $event->user;
            if (! $user instanceof MustVerifyEmail || $user->hasVerifiedEmail()) {
                return;
            }

            try {
                $user->sendEmailVerificationNotification();
            } catch (\Throwable $exception) {
                report($exception);
            }
        });
    }
}
