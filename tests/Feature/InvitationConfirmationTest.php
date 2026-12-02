<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\User;
use App\Notifications\SetPasswordInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InvitationConfirmationTest extends TestCase
{
    use RefreshDatabase;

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
