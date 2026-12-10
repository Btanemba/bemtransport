<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\PassengerPass;
use App\Models\PassType;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PassengerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_passenger_sees_their_active_pass_on_the_dashboard(): void
    {
        $person = $this->personWithRole('PSG');
        $user = User::factory()->create(['person_id' => $person->id]);
        $pass = $this->paidPass($person, now()->subDay(), now()->addDays(29));
        RfidCard::create([
            'person_id' => $person->id,
            'card_number' => 'BEM-CARD-0042',
            'card_uid' => 'UID0042',
            'status' => 'active',
            'issued_at' => now(),
        ]);

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('dashboard'))
            ->assertOk()
            ->assertSee('Digital travel pass')
            ->assertSee('Monthly Pass')
            ->assertSee('BEM-CARD-0042')
            ->assertDontSee('BEM-' . str_pad((string) $pass->id, 8, '0', STR_PAD_LEFT))
            ->assertSee('ACTIVE')
            ->assertSee('USD 150.00')
            ->assertDontSee('No active bus pass');
    }

    public function test_pass_number_falls_back_to_the_pass_reference_without_an_active_card(): void
    {
        $person = $this->personWithRole('PSG');
        $user = User::factory()->create(['person_id' => $person->id]);
        $pass = $this->paidPass($person, now()->subDay(), now()->addDays(29));

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('dashboard'))
            ->assertOk()
            ->assertSee('BEM-' . str_pad((string) $pass->id, 8, '0', STR_PAD_LEFT));
    }

    public function test_passenger_sees_an_upcoming_pass_when_none_is_active_yet(): void
    {
        $person = $this->personWithRole('PSG');
        $user = User::factory()->create(['person_id' => $person->id]);
        $this->paidPass($person, now()->addDay(), now()->addDays(31));

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('dashboard'))
            ->assertOk()
            ->assertSee('UPCOMING')
            ->assertDontSee('No active bus pass');
    }

    public function test_passenger_without_a_pass_sees_the_empty_state(): void
    {
        $person = $this->personWithRole('PSG');
        $user = User::factory()->create(['person_id' => $person->id]);
        // An expired pass must not show up as active.
        $this->paidPass($person, now()->subDays(40), now()->subDays(10));

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('dashboard'))
            ->assertOk()
            ->assertSee('No active bus pass')
            ->assertDontSee('Digital travel pass');
    }

    public function test_admin_dashboard_is_unchanged(): void
    {
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);

        $this->actingAs($admin, 'backpack')
            ->get(backpack_url('dashboard'))
            ->assertOk()
            ->assertSee(trans('backpack::base.welcome'))
            ->assertDontSee('Digital travel pass');
    }

    private function personWithRole(string $code): Person
    {
        $person = Person::create([
            'first_name' => $code,
            'last_name' => 'User',
            'phone' => fake()->unique()->numerify('077#######'),
            'account_status' => Person::STATUS_APPROVED,
        ]);

        $person->bemRoles()->attach(
            BemRole::firstOrCreate(['code' => $code], ['name' => $code])
        );

        return $person;
    }

    private function paidPass(Person $person, $startsAt, $expiresAt): PassengerPass
    {
        $passType = PassType::firstOrCreate(
            ['code' => 'MONTHLY'],
            [
                'name' => 'Monthly Pass',
                'price' => '150.00',
                'currency' => 'USD',
                'duration_hours' => 720,
                'is_active' => true,
            ]
        );

        return PassengerPass::create([
            'person_id' => $person->id,
            'pass_type_id' => $passType->id,
            'status' => PassengerPass::STATUS_PAID,
            'amount' => '150.00',
            'currency' => 'USD',
            'duration_minutes' => 720 * 60,
            'paid_at' => $startsAt,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
        ]);
    }
}
