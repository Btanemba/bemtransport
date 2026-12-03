<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['backpack.base.registration_open' => true]);
    }

    public function test_register_form_only_asks_for_email_and_password(): void
    {
        $response = $this->get(route('backpack.auth.register'))->assertOk();

        $this->assertStringNotContainsString('name="name"', $response->getContent());
        $response->assertSee('name="email"', false)->assertSee('name="password"', false);
    }

    public function test_registration_creates_a_linked_person_with_the_psg_role(): void
    {
        Notification::fake();

        $this->post(route('backpack.auth.register'), [
            'email' => 'passenger@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'passenger@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->person_id);
        $this->assertSame('passenger', $user->name);
        $this->assertSame('passenger', $user->person->first_name);
        $this->assertTrue($user->person->bemRoles()->where('code', 'PSG')->exists());
    }

    public function test_registration_reuses_an_existing_psg_role(): void
    {
        Notification::fake();
        $existing = BemRole::create(['code' => 'PSG', 'name' => 'Passenger', 'description' => '']);

        $this->post(route('backpack.auth.register'), [
            'email' => 'rider@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $this->assertSame(1, BemRole::where('code', 'PSG')->count());
        $person = User::where('email', 'rider@example.com')->first()->person;
        $this->assertTrue($person->bemRoles()->whereKey($existing->id)->exists());
    }

    public function test_registration_does_not_require_a_name(): void
    {
        Notification::fake();

        $this->post(route('backpack.auth.register'), [
            'email' => 'noname@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionDoesntHaveErrors();

        $this->assertDatabaseHas('users', ['email' => 'noname@example.com']);
    }

    public function test_registration_rejects_duplicate_emails_and_creates_nothing(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $personCount = Person::count();

        $this->post(route('backpack.auth.register'), [
            'email' => 'taken@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('email');

        $this->assertSame($personCount, Person::count());
    }

    public function test_user_with_incomplete_profile_is_redirected_to_my_profile(): void
    {
        Notification::fake();
        $this->post(route('backpack.auth.register'), [
            'email' => 'incomplete@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $user = User::where('email', 'incomplete@example.com')->first();
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user, 'backpack')
            ->get(route('backpack.dashboard'))
            ->assertRedirect(route('person.my-profile'));

        // The profile edit page itself must stay reachable (no redirect loop).
        $this->actingAs($user, 'backpack')
            ->get(backpack_url('person/' . $user->person_id . '/edit'))
            ->assertOk();
    }

    public function test_user_with_complete_profile_reaches_the_dashboard(): void
    {
        $person = Person::create(['first_name' => 'Jane', 'last_name' => 'Doe', 'phone' => '0770000000']);
        $user = User::factory()->create(['person_id' => $person->id]);

        $this->actingAs($user, 'backpack')
            ->get(route('backpack.dashboard'))
            ->assertOk();
    }
}
