<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\PassengerPass;
use App\Models\PassType;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\TransportRoute;
use App\Models\User;
use App\Services\PassengerPassService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PassCoverageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $person = Person::create([
            'first_name' => 'Admin', 'last_name' => 'User', 'phone' => '0771234567',
        ]);
        $person->bemRoles()->attach(BemRole::firstOrCreate(['code' => 'ADM'], ['name' => 'Admin']));

        return User::factory()->create(['person_id' => $person->id]);
    }

    private function fareInput(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Daily fare', 'code' => 'DAILY', 'price' => '5.00',
            'currency' => 'USD', 'duration_hours' => 24, 'is_active' => 1,
        ], $overrides);
    }

    public function test_admin_sets_fare_coverage_without_selecting_routes(): void
    {
        PassType::create($this->fareInput(['name' => 'Bus Card', 'code' => 'CARD', 'duration_hours' => 700000]));
        $this->actingAs($this->admin(), 'backpack');

        $this->get(backpack_url('pass-type/create'))->assertOk()
            ->assertSee('Coverage')->assertDontSee('Covered routes');
        $this->post(backpack_url('pass-type'), $this->fareInput(['coverage' => 'county']))
            ->assertSessionHasNoErrors();
        $fare = PassType::where('code', 'DAILY')->firstOrFail();
        $this->assertSame('county', $fare->coverage);
        $this->get(backpack_url('pass-type/' . $fare->id . '/edit'))
            ->assertOk()->assertDontSee('Covered routes');
        $this->get(backpack_url('passenger-pass/create'))->assertOk()->assertSee('Daily fare');
        $this->get('/fees')->assertOk()->assertSeeInOrder(['Daily fare', 'USD 5.00', 'County'])
            ->assertSee('All city and county routes')->assertSee('Card fee')
            ->assertSee('Bus Card')->assertDontSee('700000 hours');

        $this->put(backpack_url('pass-type/' . $fare->id), $this->fareInput(['coverage' => 'city']))
            ->assertSessionHasNoErrors();
        $this->get('/fees')->assertSee('Monrovia City')->assertSee('All city routes')
            ->assertSee('<span class="sr-only">Coverage: </span>Monrovia City', false);
    }

    public function test_travel_fares_require_coverage_but_card_fee_does_not(): void
    {
        $this->actingAs($this->admin(), 'backpack');
        $form = $this->get(backpack_url('pass-type/create'))->assertOk();
        $this->assertMatchesRegularExpression(
            '/<div(?=[^>]*bp-field-name="coverage")(?=[^>]*class="[^"]*\\brequired\\b)[^>]*>/',
            $form->getContent()
        );
        $form->assertSee('Required for travel passes.');
        $this->post(backpack_url('pass-type'), $this->fareInput())->assertSessionHasErrors('coverage');
        $this->post(backpack_url('pass-type'), $this->fareInput(['coverage' => 'other']))
            ->assertSessionHasErrors('coverage');
        $fare = PassType::create($this->fareInput(['coverage' => 'city']));
        $this->put(backpack_url('pass-type/' . $fare->id), $this->fareInput())
            ->assertSessionHasErrors('coverage');
        $this->assertSame('city', $fare->fresh()->coverage);
        $this->post(backpack_url('pass-type'), $this->fareInput(['name' => 'Bus Card', 'code' => 'CARD']))
            ->assertSessionHasNoErrors();
    }

    public function test_admin_classifies_routes_and_must_choose_a_valid_classification(): void
    {
        $this->actingAs($this->admin(), 'backpack');
        $start = DB::table('stops')->insertGetId(['name' => 'Start']);
        $end = DB::table('stops')->insertGetId(['name' => 'End']);
        $input = ['name' => 'Route', 'status' => 'active', 'stop_ids' => [$start, $end]];

        $this->get(backpack_url('transport-route/create'))->assertOk()->assertSee('Route coverage');
        $this->post(backpack_url('transport-route'), $input)->assertSessionHasErrors('coverage');
        $this->post(backpack_url('transport-route'), $input + ['coverage' => 'other'])
            ->assertSessionHasErrors('coverage');
        $this->post(backpack_url('transport-route'), $input + ['coverage' => 'city'])
            ->assertSessionHasNoErrors();

        $route = TransportRoute::where('name', 'Route')->firstOrFail();
        $this->assertSame('city', $route->coverage);
        $this->put(backpack_url('transport-route/' . $route->id), $input + ['coverage' => 'county'])
            ->assertSessionHasNoErrors();
        $this->assertSame('county', $route->fresh()->coverage);
        $this->post(backpack_url('transport-route/search'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('County');
        $this->get(route('services'))->assertOk()->assertSee('Coverage: County');
    }

    public function test_issued_pass_coverage_uses_current_route_classification(): void
    {
        $cityRoute = TransportRoute::create(['name' => 'City Loop', 'status' => 'active', 'coverage' => 'city']);
        $countyRoute = TransportRoute::create(['name' => 'County Express', 'status' => 'active', 'coverage' => 'county']);
        $unknownRoute = TransportRoute::create(['name' => 'Unknown', 'status' => 'active']);
        $cityPass = new PassengerPass(['coverage' => 'city']);
        $countyPass = new PassengerPass(['coverage' => 'county']);
        $legacyPass = new PassengerPass;

        $this->assertTrue($cityPass->coversRoute($cityRoute));
        $this->assertFalse($cityPass->coversRoute($countyRoute));
        $this->assertTrue($countyPass->coversRoute($cityRoute));
        $this->assertTrue($countyPass->coversRoute($countyRoute));
        $this->assertFalse($countyPass->coversRoute($unknownRoute));
        $this->assertFalse($legacyPass->coversRoute($cityRoute));

        $unknownRoute->update(['coverage' => 'city']);
        $this->assertTrue($cityPass->coversRoute($unknownRoute->fresh()));
        $cityRoute->update(['coverage' => 'county']);
        $this->assertFalse($cityPass->coversRoute($cityRoute->fresh()));
        $this->assertTrue($countyPass->coversRoute($cityRoute->fresh()));
    }

    public function test_pass_keeps_its_coverage_category_when_fare_changes(): void
    {
        $fare = PassType::create($this->fareInput(['coverage' => 'city']));
        $person = Person::create([
            'first_name' => 'Passenger', 'last_name' => 'User',
            'phone' => '0771234567', 'account_status' => Person::STATUS_APPROVED,
        ]);
        $person->bemRoles()->attach(BemRole::firstOrCreate(['code' => 'PSG'], ['name' => 'Passenger']));
        RfidCard::create([
            'person_id' => $person->id, 'card_number' => 'CARD-1', 'card_uid' => 'UID-1', 'status' => 'active',
        ]);

        $pass = app(PassengerPassService::class)->createPass($person->id, $fare->id);
        $route = TransportRoute::create(['name' => 'New City Route', 'status' => 'active', 'coverage' => 'city']);
        $this->assertTrue($pass->fresh()->coversRoute($route));
        $route->update(['coverage' => 'county']);
        $this->assertFalse($pass->fresh()->coversRoute($route->fresh()));
        $fare->update(['coverage' => 'county']);
        app(PassengerPassService::class)->updatePendingPass($pass->id, $person->id, $fare->id, PassengerPass::STATUS_PAID);
        $this->assertSame('city', $pass->fresh()->coverage);

        $passengerUser = User::factory()->create(['person_id' => $person->id]);
        $this->actingAs($passengerUser, 'backpack')->get(backpack_url('dashboard'))
            ->assertOk()->assertSee('Coverage: City')->assertSee('All city routes');
    }

    public function test_legacy_coverage_is_unspecified_instead_of_inferred(): void
    {
        $fare = PassType::create($this->fareInput());
        $this->assertSame('Unspecified', $fare->coverage_label);
        $this->get('/fees')->assertOk()->assertSee('Unspecified')
            ->assertSee('Contact us for route coverage.');
        $this->assertNull((new PassengerPass)->coverage);
    }
}
