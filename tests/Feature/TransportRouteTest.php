<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TransportRouteTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $code): User
    {
        $person = Person::create([
            'first_name' => $code,
            'last_name' => 'User',
            'phone' => fake()->unique()->numerify('077#######'),
        ]);
        $person->bemRoles()->attach(BemRole::firstOrCreate(['code' => $code], ['name' => $code]));

        return User::factory()->create(['person_id' => $person->id]);
    }

    public function test_departure_migration_recovers_a_partial_table_without_deleting_data(): void
    {
        Schema::drop('route_departures');
        Schema::create('route_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->string('day_group', 20);
            $table->time('departure_time')->nullable();
        });
        $routeId = DB::table('transport_routes')->insertGetId(['name' => 'Existing', 'status' => 'active']);
        DB::table('route_departures')->insert(['transport_route_id' => $routeId, 'day_group' => 'mon_sat', 'departure_time' => '08:00']);

        $migration = require database_path('migrations/2026_12_05_000003_create_route_departures_table.php');
        $migration->up();
        $migration->up();

        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'departure_time' => '08:00']);
        $this->assertTrue(Schema::hasIndex('route_departures', ['transport_route_id', 'day_group', 'departure_time'], 'unique'));
    }

    public function test_admin_can_create_and_reuse_stops_in_the_route_form(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $existing = DB::table('stops')->insertGetId(['name' => 'Airport']);

        $this->post(backpack_url('transport-route'), [
            'name' => 'Airport to Town',
            'status' => 'active',
            'coverage' => 'city',
            'stop_ids' => [$existing, 'new', 'new'],
            'stop_names' => ['', 'Market', 'Town'],
        ])->assertSessionHasNoErrors();

        $this->assertSame(['Airport', 'Market', 'Town'], DB::table('route_stops')
            ->join('stops', 'stops.id', '=', 'route_stops.stop_id')
            ->orderBy('route_stops.position')->pluck('stops.name')->all());
        $this->get(backpack_url('transport-route/create'))->assertOk()->assertSee('Create new stop');
    }

    public function test_new_stop_names_are_required_and_validated_before_saving(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');

        $this->post(backpack_url('transport-route'), [
            'name' => 'Invalid', 'status' => 'active', 'stop_ids' => ['new', 'new'],
            'stop_names' => ['Airport', ''],
        ])->assertSessionHasErrors('stop_names.1');
        $this->post(backpack_url('transport-route'), [
            'name' => 'Invalid', 'status' => 'active', 'stop_ids' => ['new', 'new'],
        ])->assertSessionHasErrors(['stop_names.0', 'stop_names.1']);

        $this->assertDatabaseCount('transport_routes', 0);
        $this->assertDatabaseCount('stops', 0);
    }

    public function test_admin_can_add_a_new_stop_when_editing_a_route(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $start = DB::table('stops')->insertGetId(['name' => 'Airport']);
        $destination = DB::table('stops')->insertGetId(['name' => 'Town']);
        $this->post(backpack_url('transport-route'), [
            'name' => 'Airport to Town', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $destination],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');

        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Airport to Town', 'status' => 'active', 'coverage' => 'city',
            'stop_ids' => [$start, 'new', $destination], 'stop_names' => ['', 'Market', ''],
        ])->assertSessionHasNoErrors();

        $this->assertSame(['Airport', 'Market', 'Town'], DB::table('route_stops')
            ->join('stops', 'stops.id', '=', 'route_stops.stop_id')
            ->where('transport_route_id', $routeId)->orderBy('position')->pluck('stops.name')->all());
    }

    public function test_admin_can_create_a_route_with_ordered_stops(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');

        foreach (['Central Station', 'Market', 'Airport'] as $name) {
            $this->post(backpack_url('stop'), ['name' => $name])->assertSessionHasNoErrors();
        }

        $stopIds = DB::table('stops')->orderBy('id')->pluck('id')->all();
        $this->post(backpack_url('transport-route'), [
            'name' => 'Airport route',
            'code' => 'AIR',
            'status' => 'active',
            'coverage' => 'city',
            'stop_ids' => $stopIds,
        ])->assertSessionHasNoErrors();

        $routeId = DB::table('transport_routes')->where('code', 'AIR')->value('id');
        $this->assertNotNull($routeId);
        $this->assertSame($stopIds, DB::table('route_stops')->where('transport_route_id', $routeId)
            ->orderBy('position')->pluck('stop_id')->all());

        $this->get(backpack_url('stop'))->assertOk()
            ->assertSee('Stops list')->assertSee('Add stop')->assertSee(backpack_url('stop/create'));
        $this->get(backpack_url('transport-route'))->assertOk()
            ->assertSee('Routes list')->assertSee('Add route')->assertSee(backpack_url('transport-route/create'));
        $this->get(backpack_url('transport-route/create'))->assertOk()->assertSee('Add stop');
        $this->get(backpack_url('transport-route/' . $routeId . '/show'))->assertOk()->assertSee('Central Station');
    }

    public function test_admin_can_manage_a_shared_stop_from_the_stops_screen(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $this->post(backpack_url('stop'), ['name' => 'Airport', 'location' => 'Terminal 1'])
            ->assertSessionHasNoErrors();
        $stopId = DB::table('stops')->value('id');
        $destinationId = DB::table('stops')->insertGetId(['name' => 'Town']);
        $this->post(backpack_url('transport-route'), [
            'name' => 'Airport route', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$stopId, $destinationId],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');

        $this->get(backpack_url('stop'))->assertOk()->assertSee(backpack_url('stop'));
        $this->get(backpack_url('stop/' . $stopId . '/edit'))->assertOk()->assertSee('Terminal 1');
        $this->put(backpack_url('stop/' . $stopId), ['name' => 'Airport Terminal', 'location' => 'Terminal 2'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('stops', ['id' => $stopId, 'name' => 'Airport Terminal', 'location' => 'Terminal 2']);
        $this->get(backpack_url('transport-route/' . $routeId . '/show'))->assertOk()->assertSee('Airport Terminal');
        $this->delete(backpack_url('stop/' . $stopId))->assertStatus(409);
    }

    public function test_admin_can_edit_and_reorder_stops(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        foreach (['Start', 'Middle', 'End'] as $name) {
            $this->post(backpack_url('stop'), ['name' => $name])->assertSessionHasNoErrors();
        }
        $stopIds = DB::table('stops')->orderBy('id')->pluck('id')->all();
        $this->post(backpack_url('transport-route'), [
            'name' => 'Original', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => $stopIds,
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');

        $this->get(backpack_url('transport-route/' . $routeId . '/edit'))->assertOk()
            ->assertSee('Start')->assertSee('Middle')->assertSee('End');
        $reordered = [$stopIds[2], $stopIds[0], $stopIds[1]];
        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Updated', 'status' => 'inactive', 'coverage' => 'city', 'stop_ids' => $reordered,
        ])->assertSessionHasNoErrors();

        $this->assertSame($reordered, DB::table('route_stops')->where('transport_route_id', $routeId)
            ->orderBy('position')->pluck('stop_id')->all());
        $this->assertDatabaseHas('transport_routes', ['id' => $routeId, 'name' => 'Updated', 'status' => 'inactive']);
        $this->delete(backpack_url('stop/' . $stopIds[0]))->assertStatus(409);
        $this->assertDatabaseHas('stops', ['id' => $stopIds[0]]);
    }

    public function test_invalid_stops_do_not_create_or_change_a_route(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $this->post(backpack_url('stop'), ['name' => 'Start'])->assertSessionHasNoErrors();
        $stopId = DB::table('stops')->value('id');
        $this->post(backpack_url('transport-route'), [
            'name' => 'Invalid', 'status' => 'active', 'stop_ids' => [$stopId],
        ])->assertSessionHasErrors('stop_ids');
        $this->post(backpack_url('transport-route'), [
            'name' => 'Invalid', 'status' => 'active', 'stop_ids' => [$stopId, 99999],
        ])->assertSessionHasErrors('stop_ids.1');
        $this->assertDatabaseCount('transport_routes', 0);

        $destinationId = DB::table('stops')->insertGetId(['name' => 'End']);
        $this->post(backpack_url('transport-route'), [
            'name' => 'Valid', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$stopId, $destinationId],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');
        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Changed', 'status' => 'active', 'stop_ids' => [$stopId, 99999],
        ])->assertSessionHasErrors('stop_ids.1');
        $this->assertDatabaseHas('transport_routes', ['id' => $routeId, 'name' => 'Valid']);
        $this->assertDatabaseCount('route_stops', 2);
    }

    public function test_duplicate_saved_stops_are_rejected_on_create_and_update(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $start = DB::table('stops')->insertGetId(['name' => 'Start']);
        $destination = DB::table('stops')->insertGetId(['name' => 'End']);

        $this->post(backpack_url('transport-route'), [
            'name' => 'Duplicate', 'status' => 'active', 'stop_ids' => [$start, (string) $start],
        ])->assertSessionHasErrors(['stop_ids.0', 'stop_ids.1']);
        $this->assertDatabaseCount('transport_routes', 0);

        $this->post(backpack_url('transport-route'), [
            'name' => 'Valid', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $destination],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');
        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Changed', 'status' => 'active', 'stop_ids' => [$start, $start],
        ])->assertSessionHasErrors(['stop_ids.0', 'stop_ids.1']);
        $this->assertDatabaseHas('transport_routes', ['id' => $routeId, 'name' => 'Valid']);
        $this->assertSame([$start, $destination], DB::table('route_stops')->where('transport_route_id', $routeId)
            ->orderBy('position')->pluck('stop_id')->all());
    }

    public function test_passengers_cannot_manage_routes_or_stops(): void
    {
        $this->actingAs($this->userWithRole('PSG'), 'backpack');
        foreach (['stop', 'stop/create', 'transport-route', 'transport-route/create'] as $path) {
            $this->get(backpack_url($path))->assertForbidden();
        }
        $this->post(backpack_url('stop'), ['name' => 'No access'])->assertForbidden();
        $this->post(backpack_url('transport-route'), [])->assertForbidden();
    }

    public function test_public_services_page_shows_only_active_routes_in_stop_order(): void
    {
        $routeId = DB::table('transport_routes')->insertGetId(['name' => 'Airport service', 'code' => 'AIR', 'status' => 'active']);
        DB::table('transport_routes')->insert(['name' => 'Hidden service', 'status' => 'inactive']);
        $start = DB::table('stops')->insertGetId(['name' => 'Central Station']);
        $middle = DB::table('stops')->insertGetId(['name' => 'Market']);
        $destination = DB::table('stops')->insertGetId(['name' => 'Airport']);
        foreach ([$destination, $start, $middle] as $index => $stopId) {
            DB::table('route_stops')->insert([
                'transport_route_id' => $routeId, 'stop_id' => $stopId, 'position' => [3, 1, 2][$index],
            ]);
        }

        $this->get(route('services'))->assertOk()->assertSee('Airport service')->assertSee('AIR')
            ->assertSeeInOrder(['Central Station', 'Market', 'Airport'])
            ->assertDontSee('Hidden service')->assertDontSee('There are no routes available at the moment.');
    }

    public function test_public_services_page_shows_an_empty_state_without_active_routes(): void
    {
        DB::table('transport_routes')->insert(['name' => 'Hidden service', 'status' => 'inactive']);

        $this->get(route('services'))->assertOk()->assertSee('There are no routes available at the moment.')
            ->assertDontSee('Hidden service');
    }

    public function test_admin_can_save_and_update_departures_for_each_service_period(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $start = DB::table('stops')->insertGetId(['name' => 'Start']);
        $end = DB::table('stops')->insertGetId(['name' => 'End']);
        $this->get(backpack_url('transport-route/create'))->assertOk()->assertSee('Monday–Saturday')->assertSee('Sunday');

        $this->post(backpack_url('transport-route'), [
            'name' => 'Scheduled route', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $end],
            'schedule' => [
                'mon_sat' => ['status' => 'departures', 'times' => ['15:30', '08:00']],
                'sunday' => ['status' => 'no_service', 'times' => []],
            ],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');
        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'mon_sat', 'departure_time' => '08:00']);
        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'sunday', 'departure_time' => null]);
        $this->get(route('services'))->assertOk()->assertSeeInOrder(['Monday–Saturday', '08:00', '15:30', 'Sunday', 'No service']);
        $this->get(backpack_url('transport-route/' . $routeId . '/edit'))->assertOk()->assertSee('08:00')->assertSee('15:30');

        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Scheduled route', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $end],
            'schedule' => [
                'mon_sat' => ['status' => 'not_set', 'times' => []],
                'sunday' => ['status' => 'departures', 'times' => ['10:15']],
            ],
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'mon_sat']);
        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'sunday', 'departure_time' => '10:15']);
        $this->get(route('services'))->assertOk()->assertSeeInOrder(['Monday–Saturday', 'Schedule not available', 'Sunday', '10:15']);
    }

    public function test_invalid_departures_do_not_change_a_route_or_its_schedule(): void
    {
        $this->actingAs($this->userWithRole('ADM'), 'backpack');
        $start = DB::table('stops')->insertGetId(['name' => 'Start']);
        $end = DB::table('stops')->insertGetId(['name' => 'End']);
        $this->post(backpack_url('transport-route'), [
            'name' => 'Original', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $end],
            'schedule' => [
                'mon_sat' => ['status' => 'departures', 'times' => ['08:00']],
                'sunday' => ['status' => 'no_service'],
            ],
        ])->assertSessionHasNoErrors();
        $routeId = DB::table('transport_routes')->value('id');

        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Changed', 'status' => 'active', 'stop_ids' => [$start, $end],
            'schedule' => [
                'mon_sat' => ['status' => 'departures', 'times' => ['08:00', '08:00', '25:00']],
                'sunday' => ['status' => 'departures', 'times' => []],
            ],
        ])->assertSessionHasErrors(['schedule.mon_sat.times.0', 'schedule.mon_sat.times.1', 'schedule.mon_sat.times.2', 'schedule.sunday.times']);
        $this->assertDatabaseHas('transport_routes', ['id' => $routeId, 'name' => 'Original']);
        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'mon_sat', 'departure_time' => '08:00']);
        $this->assertDatabaseHas('route_departures', ['transport_route_id' => $routeId, 'day_group' => 'sunday', 'departure_time' => null]);

        $this->put(backpack_url('transport-route/' . $routeId), [
            'name' => 'Updated', 'status' => 'active', 'coverage' => 'city', 'stop_ids' => [$start, $end],
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('route_departures', 2);
    }
}
