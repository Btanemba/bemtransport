<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\User;
use App\Notifications\SetPasswordInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PersonSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_role_is_checked_on_the_linked_person(): void
    {
        $person = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $user = User::factory()->create(['person_id' => $person->id]);
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);

        $this->assertFalse($user->hasAdministratorRole());

        $person->bemRoles()->attach($role);
        $this->assertTrue($user->hasAdministratorRole());

        $this->assertFalse(User::factory()->create()->hasAdministratorRole());
    }

    public function test_only_an_administrator_can_see_and_send_an_invitation(): void
    {
        Notification::fake();
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $person = Person::create(['first_name' => 'Invited', 'last_name' => 'User']);
        $recipient = User::factory()->create(['person_id' => $person->id]);
        $other = User::factory()->create();
        $invitationUrl = route('person.password-invitation', $person);

        $this->post($invitationUrl)->assertRedirect();
        $this->actingAs($other, 'backpack')->get('/admin/person/' . $person->id . '/edit')
            ->assertOk()->assertDontSee('Send password invitation');
        $this->post($invitationUrl)->assertForbidden();
        Notification::assertNothingSent();

        $this->actingAs($admin, 'backpack')->get('/admin/person/' . $person->id . '/edit')
            ->assertOk()->assertSee('Send password invitation')->assertSee($recipient->email);
        $this->from('/admin/person/' . $person->id . '/edit')->post($invitationUrl)->assertRedirect();
        Notification::assertSentTo($recipient, SetPasswordInvitation::class);

        $this->post($invitationUrl)->assertRedirect();
        Notification::assertSentToTimes($recipient, SetPasswordInvitation::class, 1);
    }

    public function test_invitation_token_can_set_a_password_and_is_single_use(): void
    {
        Notification::fake();
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $person = Person::create(['first_name' => 'Invited', 'last_name' => 'User']);
        $recipient = User::factory()->create(['person_id' => $person->id]);

        $this->actingAs($admin, 'backpack')->post(route('person.password-invitation', $person))->assertRedirect();
        $notification = Notification::sent($recipient, SetPasswordInvitation::class)->first();
        $mail = $notification->toMail($recipient);
        $this->assertSame('Set up your BEM Transport password', $mail->subject);
        $this->assertSame(
            route('backpack.auth.password.reset.token', $notification->token) . '?email=' . urlencode($recipient->email),
            $mail->actionUrl
        );
        $this->app['auth']->guard('backpack')->logout();

        $credentials = [
            'token' => $notification->token,
            'email' => $recipient->email,
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ];
        $this->get(route('backpack.auth.password.reset.token', $notification->token) . '?email=' . urlencode($recipient->email))->assertOk();
        $this->post(route('backpack.auth.password.reset'), $credentials)->assertRedirect();
        $this->assertTrue(Hash::check('new-secure-password', $recipient->fresh()->password));
        $this->assertAuthenticatedAs($recipient, 'backpack');

        $this->app['auth']->guard('backpack')->logout();
        $this->post(route('backpack.auth.password.reset'), $credentials)->assertSessionHasErrors();
    }

    public function test_inviting_a_person_without_an_account_sends_no_notification(): void
    {
        Notification::fake();
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $person = Person::create(['first_name' => 'No', 'last_name' => 'Account']);

        $this->actingAs($admin, 'backpack')->get('/admin/person/' . $person->id . '/edit')
            ->assertOk()->assertSee('does not have a user account')->assertDontSee('Send password invitation');
        $this->post(route('person.password-invitation', $person))->assertRedirect();
        Notification::assertNothingSent();
    }

    public function test_non_administrators_cannot_grant_or_modify_the_administrator_role(): void
    {
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $person = Person::create(['first_name' => 'Regular', 'last_name' => 'User']);
        $user = User::factory()->create(['person_id' => $person->id]);

        $this->actingAs($user, 'backpack');
        $this->put('/admin/person/' . $person->id, ['bem_role_id' => $role->id])->assertForbidden();
        $this->post('/admin/person', ['bem_role_id' => $role->id])->assertForbidden();
        $this->post('/admin/bem-role', ['code' => 'ADM'])->assertForbidden();
        $this->put('/admin/bem-role/' . $role->id, ['code' => 'OTHER'])->assertForbidden();
        $this->delete('/admin/bem-role/' . $role->id)->assertForbidden();
    }
}
