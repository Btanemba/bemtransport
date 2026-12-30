<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\PassType;
use App\Models\PassengerPass;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PassengerPassCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_form_requires_an_explicit_passenger_selection(): void
    {
        $passenger = $this->personWithRole('PSG');
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin, 'backpack')
            ->get(backpack_url('passenger-pass/create'))
            ->assertOk();

        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $options = $xpath->query('//select[@name="person_id"]/option');
        $this->assertSame('', $options->item(0)->getAttribute('value'));
        $this->assertSame((string) $passenger->id, $options->item(1)->getAttribute('value'));
        $this->assertFalse($options->item(1)->hasAttribute('selected'));

        $this->from(backpack_url('passenger-pass/create'))
            ->post(backpack_url('passenger-pass'), [
                'person_id' => '',
                'pass_type_id' => $passType->id,
            ])
            ->assertSessionHasErrors('person_id');
        $this->assertDatabaseCount('passenger_passes', 0);

        $response = $this->followingRedirects()
            ->from(backpack_url('passenger-pass/create'))
            ->post(backpack_url('passenger-pass'), [
                'person_id' => $passenger->id,
                'pass_type_id' => '',
            ])
            ->assertOk();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $selected = $xpath->query('//select[@name="person_id"]/option[@selected]');
        $this->assertCount(1, $selected);
        $this->assertSame((string) $passenger->id, $selected->item(0)->getAttribute('value'));
    }

    public function test_edit_form_preserves_the_passenger_selection(): void
    {
        $passenger = $this->personWithRole('PSG');
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);
        $pass = PassengerPass::create([
            'person_id' => $passenger->id,
            'pass_type_id' => $passType->id,
            'status' => PassengerPass::STATUS_PENDING_PAYMENT,
            'amount' => '5.00',
            'currency' => 'USD',
            'duration_minutes' => 1500,
        ]);

        $response = $this->actingAs($admin, 'backpack')
            ->get(backpack_url('passenger-pass/' . $pass->id . '/edit'))
            ->assertOk();

        $document = new \DOMDocument();
        $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $selected = $xpath->query('//select[@name="person_id"]/option[@selected]');
        $this->assertCount(1, $selected);
        $this->assertSame((string) $passenger->id, $selected->item(0)->getAttribute('value'));
    }

    public function test_admin_crud_uses_the_service_to_create_a_pending_pass(): void
    {
        $passenger = $this->personWithRole('PSG');
        $this->activeCardFor($passenger);
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'backpack')
            ->post(backpack_url('passenger-pass'), [
                'person_id' => $passenger->id,
                'pass_type_id' => $passType->id,
                'status' => 'paid',
                'amount' => '0.01',
                'currency' => 'LRD',
                'duration_minutes' => 1,
                'paid_at' => now()->toDateTimeString(),
            ])
            ->assertRedirect(backpack_url('passenger-pass'));

        $this->assertDatabaseHas('passenger_passes', [
            'person_id' => $passenger->id,
            'pass_type_id' => $passType->id,
            'status' => 'pending_payment',
            'amount' => '5.00',
            'currency' => 'USD',
            'duration_minutes' => 1500,
            'paid_at' => null,
            'starts_at' => null,
            'expires_at' => null,
        ]);
    }

    public function test_admin_can_mark_a_pending_pass_paid_and_validity_is_set(): void
    {
        $passenger = $this->personWithRole('PSG');
        $this->activeCardFor($passenger);
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'backpack')
            ->post(backpack_url('passenger-pass'), [
                'person_id' => $passenger->id,
                'pass_type_id' => $passType->id,
            ])
            ->assertRedirect(backpack_url('passenger-pass'));

        $pass = PassengerPass::query()->firstOrFail();

        $this->put(backpack_url('passenger-pass/' . $pass->id), [
            'person_id' => $passenger->id,
            'pass_type_id' => $passType->id,
            'status' => PassengerPass::STATUS_PAID,
        ])->assertRedirect(backpack_url('passenger-pass'));

        $pass->refresh();

        $this->assertSame(PassengerPass::STATUS_PAID, $pass->status);
        $this->assertNotNull($pass->paid_at);
        $this->assertTrue($pass->paid_at->equalTo($pass->starts_at));
        $this->assertTrue(
            $pass->expires_at->equalTo($pass->starts_at->copy()->addMinutes(1500))
        );
    }

    public function test_passenger_pass_list_renders_the_custom_dashboard(): void
    {
        $passenger = $this->personWithRole('PSG');
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);
        $pass = PassengerPass::create([
            'person_id' => $passenger->id,
            'pass_type_id' => $passType->id,
            'status' => PassengerPass::STATUS_PENDING_PAYMENT,
            'amount' => '5.00',
            'currency' => 'USD',
            'duration_minutes' => 1500,
        ]);

        $this->actingAs($admin, 'backpack')
            ->get(backpack_url('passenger-pass'))
            ->assertOk()
            ->assertSee('Passenger passes')
            ->assertSee('Active now')
            ->assertSee('Awaiting payment')
            ->assertSee('Pass activity');

            $statusBadge = view('admin.passenger-passes.status', ['entry' => $pass])->render();
            $this->assertStringContainsString('Pending payment', $statusBadge);
    }

        public function test_passenger_pass_list_can_be_filtered_by_month_and_year(): void
        {
            $admin = User::factory()->create([
                'person_id' => $this->personWithRole('ADM')->id,
            ]);

            $this->actingAs($admin, 'backpack')
                ->get(backpack_url('passenger-pass') . '?month=2026-11')
                ->assertOk()
                ->assertSee('November 2026')
                ->assertSee('value="2026-11"', false);
        }

    public function test_passenger_pass_total_respects_selected_pass_and_status_filters(): void
    {
        $passenger = $this->personWithRole('PSG');
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $dailyPass = PassType::create([
            'name' => 'Daily Pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);
        $weeklyPass = PassType::create([
            'name' => 'Weekly Pass',
            'code' => 'WEEK',
            'price' => '10.00',
            'currency' => 'USD',
            'duration_hours' => 168,
            'is_active' => true,
        ]);

        foreach ([
            [$dailyPass, PassengerPass::STATUS_PENDING_PAYMENT, '5.00'],
            [$dailyPass, PassengerPass::STATUS_PAYMENT_FAILED, '5.00'],
            [$weeklyPass, PassengerPass::STATUS_PENDING_PAYMENT, '10.00'],
        ] as [$passType, $status, $amount]) {
            PassengerPass::create([
                'person_id' => $passenger->id,
                'pass_type_id' => $passType->id,
                'status' => $status,
                'amount' => $amount,
                'currency' => 'USD',
                'duration_minutes' => $passType->duration_hours * 60,
            ]);
        }

        $this->actingAs($admin, 'backpack')
            ->get(backpack_url('passenger-pass') . '?' . http_build_query([
                'month' => now()->format('Y-m'),
                'pass_type_id' => $dailyPass->id,
                'status' => PassengerPass::STATUS_PENDING_PAYMENT,
            ]))
            ->assertOk()
            ->assertSee('USD 5.00')
            ->assertDontSee('USD 20.00');
    }

    public function test_a_pass_cannot_be_created_for_a_passenger_without_an_active_bus_card(): void
    {
        $passenger = $this->personWithRole('PSG');
        $admin = User::factory()->create([
            'person_id' => $this->personWithRole('ADM')->id,
        ]);
        $passType = PassType::create([
            'name' => '25-hour pass',
            'code' => 'DAY_25H',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 25,
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'backpack')
            ->post(backpack_url('passenger-pass'), [
                'person_id' => $passenger->id,
                'pass_type_id' => $passType->id,
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('passenger_passes', 0);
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

    private function activeCardFor(Person $person): RfidCard
    {
        return RfidCard::create([
            'person_id' => $person->id,
            'card_number' => 'CARD-' . $person->id,
            'card_uid' => 'UID-' . $person->id,
            'status' => 'active',
            'issued_at' => now(),
        ]);
    }
}
