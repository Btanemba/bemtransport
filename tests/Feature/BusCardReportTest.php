<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\CardReport;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusCardReportTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $code = 'PSG'): User
    {
        $person = Person::create([
            'first_name' => $code === 'ADM' ? 'Administrator' : 'Passenger',
            'last_name' => 'Rider',
            'phone' => fake()->unique()->numerify('077#######'),
        ]);
        $role = BemRole::firstOrCreate(['code' => $code], ['name' => $code, 'description' => '']);
        $person->bemRoles()->attach($role);

        return User::factory()->create(['person_id' => $person->id]);
    }

    private function activeCardFor(User $user, string $number = 'CARD001'): RfidCard
    {
        return RfidCard::create([
            'person_id' => $user->person_id, 'card_number' => $number,
            'card_uid' => $number . '-UID', 'status' => 'active', 'issued_at' => now(),
        ]);
    }

    public function test_passenger_sees_report_button_and_reporting_missing_deactivates_card(): void
    {
        $user = $this->userWithRole();
        $card = $this->activeCardFor($user);

        $this->actingAs($user, 'backpack')->get(route('bus-card.index'))
            ->assertOk()->assertSee('<h2>Passenger Rider</h2>', false)->assertSee('Report missing/stolen');

        $this->post(route('bus-card.report'), ['reason' => 'missing', 'report_note' => 'Left it on the bus'])
            ->assertSessionHasNoErrors()->assertRedirect(route('bus-card.index'));

        $card->refresh();
        $this->assertSame('lost', $card->status);
        $this->assertNotNull($card->blocked_at);
        $this->assertDatabaseHas('card_reports', [
            'person_id' => $user->person_id, 'rfid_card_id' => $card->id,
            'reason' => 'missing', 'note' => 'Left it on the bus',
        ]);

        // Status changes immediately on the passenger page and a replacement can be requested.
        $this->get(route('bus-card.index'))->assertOk()
            ->assertSee('<h2>Passenger Rider</h2>', false)->assertSee('Lost')->assertSee('Request a replacement card')
            ->assertDontSee('Report missing/stolen');
    }

    public function test_reporting_stolen_marks_card_stolen(): void
    {
        $user = $this->userWithRole();
        $card = $this->activeCardFor($user);

        $this->actingAs($user, 'backpack')->post(route('bus-card.report'), ['reason' => 'stolen'])
            ->assertSessionHasNoErrors();

        $this->assertSame('stolen', $card->fresh()->status);
        $this->assertDatabaseHas('card_reports', ['rfid_card_id' => $card->id, 'reason' => 'stolen']);
    }

    public function test_invalid_reason_or_missing_active_card_is_rejected(): void
    {
        $user = $this->userWithRole();
        $this->activeCardFor($user);

        $this->actingAs($user, 'backpack')->post(route('bus-card.report'), ['reason' => 'damaged'])
            ->assertSessionHasErrors('reason');

        $cardless = $this->userWithRole();
        $this->actingAs($cardless, 'backpack')->post(route('bus-card.report'), ['reason' => 'missing'])
            ->assertSessionHasErrors('reason');

        $this->assertSame(0, CardReport::count());
    }

    public function test_passenger_cannot_report_someone_elses_card_and_guests_are_redirected(): void
    {
        $this->post(route('bus-card.report'), ['reason' => 'missing'])->assertRedirect();

        $owner = $this->userWithRole();
        $card = $this->activeCardFor($owner, 'OWNER001');
        $other = $this->userWithRole();

        $this->actingAs($other, 'backpack')->post(route('bus-card.report'), ['reason' => 'stolen'])
            ->assertSessionHasErrors('reason');

        $this->assertSame('active', $card->fresh()->status);
        $this->assertSame(0, CardReport::count());
    }
}
