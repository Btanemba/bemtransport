<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function verificationUrl(User $user): string
    {
        return URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ]);
    }

    public function test_guest_can_verify_email_from_a_different_device(): void
    {
        $user = User::factory()->unverified()->create();

        // No session, no backpack_email_verification cookie — simulates
        // opening the link in a different browser than the registration one.
        $this->get($this->verificationUrl($user))
            ->assertRedirect(route('backpack.auth.login'))
            ->assertSessionHas('status');

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_logged_in_user_is_sent_to_the_dashboard_after_verifying(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user, 'backpack')
            ->get($this->verificationUrl($user))
            ->assertRedirect(backpack_url('dashboard'));

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_link_with_invalid_signature_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $this->get(route('verification.verify', [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ]))->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_link_with_wrong_email_hash_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->getKey(),
            'hash' => sha1('someone-else@example.com'),
        ]);

        $this->get($url)->assertForbidden();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_already_verified_user_is_redirected_without_error(): void
    {
        $user = User::factory()->create();

        $this->get($this->verificationUrl($user))
            ->assertRedirect(route('backpack.auth.login'));
    }
}
