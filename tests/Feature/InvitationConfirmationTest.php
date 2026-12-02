<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\User;
use App\Notifications\SetPasswordInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Mailer;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class InvitationConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_form_prefills_and_locks_email_from_the_link(): void
    {
        $response = $this->get(route('backpack.auth.password.reset.token', [
            'token' => 'example-token',
            'email' => 'passenger@example.com',
        ]));

        $response->assertOk()->assertSee('value="passenger@example.com"', false)
            ->assertSee('readonly', false);
    }

    public function test_reset_form_allows_email_entry_when_the_link_has_no_email(): void
    {
        $response = $this->get(route('backpack.auth.password.reset.token', ['token' => 'example-token']))->assertOk();
        preg_match('/<input[^>]*name="email"[^>]*>/', $response->getContent(), $matches);

        $this->assertNotEmpty($matches);
        $this->assertStringNotContainsString('readonly', $matches[0]);
    }

    public function test_reset_keeps_link_email_after_validation_and_accepts_it_for_password_change(): void
    {
        $recipient = User::factory()->create(['email' => 'passenger@example.com']);
        $broker = Password::broker(config('backpack.base.passwords'));
        if (! $broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
            $this->fail('The password broker is unavailable.');
        }
        $token = $broker->createToken($recipient);
        $url = route('backpack.auth.password.reset.token', ['token' => $token, 'email' => $recipient->email]);

        $this->from($url)->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors('password')->assertRedirect($url);
        $this->get($url)->assertOk()->assertSee('value="passenger@example.com"', false)->assertSee('readonly', false);

        $this->from($url)->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password', $recipient->fresh()->password));
    }

    public function test_password_reset_sends_verification_only_after_success_for_unverified_user(): void
    {
        Notification::fake();
        $recipient = User::factory()->unverified()->create();
        $broker = Password::broker(config('backpack.base.passwords'));
        if (! $broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
            $this->fail('The password broker is unavailable.');
        }
        $token = $broker->createToken($recipient);

        $this->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors('password');
        Notification::assertNothingSent();

        $this->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();
        Notification::assertSentToTimes($recipient, VerifyEmail::class, 1);
    }

    public function test_password_reset_does_not_send_verification_to_verified_user(): void
    {
        Notification::fake();
        $recipient = User::factory()->create();
        $broker = Password::broker(config('backpack.base.passwords'));
        if (! $broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
            $this->fail('The password broker is unavailable.');
        }
        $token = $broker->createToken($recipient);

        $this->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();
        Notification::assertNothingSent();
    }

    public function test_password_reset_sends_a_rendered_verification_email(): void
    {
        config(['mail.default' => 'array']);
        $recipient = User::factory()->unverified()->create();
        $broker = Password::broker(config('backpack.base.passwords'));
        if (! $broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
            $this->fail('The password broker is unavailable.');
        }
        $token = $broker->createToken($recipient);

        $this->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $mailer = Mail::mailer('array');
        if (! $mailer instanceof Mailer) {
            $this->fail('The Laravel mailer is unavailable.');
        }
        $transport = $mailer->getSymfonyTransport();
        if (! $transport instanceof ArrayTransport) {
            $this->fail('The array mail transport is unavailable.');
        }
        $messages = $transport->messages();
        $this->assertCount(1, $messages);
        $message = $messages->first()->getOriginalMessage();
        $this->assertSame($recipient->email, $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('Verify Email Address', $message->getHtmlBody());
        $this->assertStringContainsString('bem-verify-email', $message->getHtmlBody());
        $this->assertStringContainsString($recipient->name, $message->getHtmlBody());
        preg_match('/href="([^"]+)"/', $message->getHtmlBody(), $matches);
        $this->assertNotEmpty($matches);
        $this->get(html_entity_decode($matches[1]))->assertRedirect();
        $this->assertTrue($recipient->fresh()->hasVerifiedEmail());
    }

    public function test_password_reset_succeeds_when_verification_email_fails(): void
    {
        Notification::shouldReceive('send')->once()->andThrow(new \RuntimeException('Mail transport unavailable'));
        $recipient = User::factory()->unverified()->create();
        $broker = Password::broker(config('backpack.base.passwords'));
        if (! $broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
            $this->fail('The password broker is unavailable.');
        }
        $token = $broker->createToken($recipient);

        $this->post(route('backpack.auth.password.reset'), [
            'token' => $token,
            'email' => $recipient->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password', $recipient->fresh()->password));
        $this->assertFalse($broker->tokenExists($recipient, $token));
    }

    public function test_verification_resend_uses_the_branded_email(): void
    {
        config(['mail.default' => 'array']);
        $recipient = User::factory()->unverified()->create();

        $this->actingAs($recipient, 'backpack')->post(route('verification.send'))->assertRedirect();

        $mailer = Mail::mailer('array');
        if (! $mailer instanceof Mailer) {
            $this->fail('The Laravel mailer is unavailable.');
        }
        $transport = $mailer->getSymfonyTransport();
        if (! $transport instanceof ArrayTransport) {
            $this->fail('The array mail transport is unavailable.');
        }
        $messages = $transport->messages();
        $this->assertCount(1, $messages);
        $message = $messages->first()->getOriginalMessage();
        $this->assertSame($recipient->email, $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('bem-verify-email', $message->getHtmlBody());
    }

    public function test_invitation_renders_and_reaches_the_mail_transport(): void
    {
        config(['mail.default' => 'array']);
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $person = Person::create(['first_name' => 'Invited', 'last_name' => 'User']);
        $recipient = User::factory()->create(['person_id' => $person->id, 'name' => 'Invited User']);

        $this->actingAs($admin, 'backpack')->post(route('person.password-invitation', $person))->assertRedirect();

        $mailer = Mail::mailer('array');
        if (! $mailer instanceof Mailer) {
            $this->fail('The Laravel mailer is unavailable.');
        }
        $transport = $mailer->getSymfonyTransport();
        if (! $transport instanceof ArrayTransport) {
            $this->fail('The array mail transport is unavailable.');
        }
        $messages = $transport->messages();
        $this->assertCount(1, $messages);
        $message = $messages->first()->getOriginalMessage();
        $this->assertSame($recipient->email, $message->getTo()[0]->getAddress());
        $this->assertStringContainsString('Invited User', $message->getHtmlBody());
        $this->assertStringContainsString('Set my password', $message->getHtmlBody());
    }

    public function test_confirmation_is_shown_after_a_successful_invitation(): void
    {
        Notification::fake();
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $person = Person::create(['first_name' => 'Invited', 'last_name' => 'User']);
        $recipient = User::factory()->create(['person_id' => $person->id]);
        $editUrl = '/admin/person/' . $person->id . '/edit';

        $this->actingAs($admin, 'backpack')->get($editUrl)->assertDontSee('Invitation already sent.');
        $this->from($editUrl)->post(route('person.password-invitation', $person))->assertRedirect($editUrl);
        Notification::assertSentTo($recipient, SetPasswordInvitation::class);
        $this->get($editUrl)->assertSee('Invitation already sent.');

        $this->from($editUrl)->post(route('person.password-invitation', $person))->assertRedirect($editUrl);
        $this->get($editUrl)->assertDontSee('Invitation already sent.');
    }
}
