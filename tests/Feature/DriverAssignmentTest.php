<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\DriverAssignment;
use App\Models\Person;
use App\Models\TransportRoute;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DriverAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private function personWithRole(string $code): Person
    {
        $person = Person::create([
            'first_name' => $code,
            'last_name' => 'Person',
            'phone' => fake()->unique()->numerify('077#######'),
        ]);
        $person->bemRoles()->attach(BemRole::firstOrCreate(['code' => $code], ['name' => $code]));

        return $person;
    }

    private function admin(): User
    {
        return User::factory()->create(['person_id' => $this->personWithRole('ADM')->id]);
    }

    private function vehicle(string $number): Vehicle
    {
        return Vehicle::create([
            'vehicle_number' => $number, 'registration_plate' => $number,
            'make' => 'Example', 'model' => 'Bus', 'seating_capacity' => 20,
        ]);
    }

    private function assignmentData(Person $driver, Vehicle $vehicle, TransportRoute $route): array
    {
        return [
            'person_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'transport_route_id' => $route->id,
            'starts_at' => '2026-12-07T08:00',
            'ends_at' => '2026-12-07T16:00',
        ];
    }

    public function test_admin_can_create_view_and_update_an_assignment(): void
    {
        $driver = $this->personWithRole('DRV');
        $vehicle = $this->vehicle('BUS-1');
        $route = TransportRoute::create(['name' => 'Town', 'status' => 'active']);
        $this->actingAs($this->admin(), 'backpack');

        $this->get(backpack_url('driver-assignment/create'))->assertOk()
            ->assertSee('DRV Person')->assertSee('BUS-1')->assertSee('Town');
        $this->post(backpack_url('driver-assignment'), $this->assignmentData($driver, $vehicle, $route))
            ->assertSessionHasNoErrors();
        $assignment = DriverAssignment::firstOrFail();
        $this->get(backpack_url('driver-assignment'))->assertOk()->assertSee('Driver assignments');
        $this->get(backpack_url('driver-assignment/' . $assignment->id . '/edit'))->assertOk()
            ->assertSee('2026-12-07T08:00:00');
        $this->put(backpack_url('driver-assignment/' . $assignment->id), array_merge(
            $this->assignmentData($driver, $vehicle, $route), ['ends_at' => '2026-12-07T17:00']
        ))->assertSessionHasNoErrors();
        $this->assertSame('2026-12-07 17:00:00', $assignment->fresh()->ends_at->toDateTimeString());
        $this->assertTrue(Schema::hasIndex('driver_assignments', ['vehicle_id', 'starts_at', 'ends_at']));
    }

    public function test_conflicts_are_rejected_but_adjacent_assignments_are_allowed(): void
    {
        $driver = $this->personWithRole('DRV');
        $otherDriver = $this->personWithRole('DRV');
        $vehicle = $this->vehicle('BUS-1');
        $otherVehicle = $this->vehicle('BUS-2');
        $route = TransportRoute::create(['name' => 'Town', 'status' => 'active']);
        $this->actingAs($this->admin(), 'backpack');
        $data = $this->assignmentData($driver, $vehicle, $route);
        $this->post(backpack_url('driver-assignment'), $data)->assertSessionHasNoErrors();
        $this->post(backpack_url('driver-assignment'), array_merge($data, ['vehicle_id' => $otherVehicle->id]))
            ->assertSessionHasErrors('person_id');
        $this->post(backpack_url('driver-assignment'), array_merge($data, ['person_id' => $otherDriver->id]))
            ->assertSessionHasErrors('vehicle_id');
        $this->post(backpack_url('driver-assignment'), array_merge($data, [
            'starts_at' => '2026-12-07T16:00', 'ends_at' => '2026-12-07T18:00',
        ]))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('driver_assignments', 2);

        $second = DriverAssignment::orderByDesc('id')->firstOrFail();
        $this->put(backpack_url('driver-assignment/' . $second->id), array_merge($data, [
            'starts_at' => '2026-12-07T15:00', 'ends_at' => '2026-12-07T18:00',
        ]))->assertSessionHasErrors(['person_id', 'vehicle_id']);
    }

    public function test_list_shows_driver_names_and_photos_or_initials(): void
    {
        Storage::fake('local');
        $driver = $this->personWithRole('DRV');
        $driver->update(['first_name' => 'Daisy', 'last_name' => 'Nyam']);
        $vehicle = $this->vehicle('BUS-1');
        $route = TransportRoute::create(['name' => 'Town', 'status' => 'active']);
        DriverAssignment::create($this->assignmentData($driver, $vehicle, $route));
        $this->actingAs($this->admin(), 'backpack');

        $this->get(backpack_url('driver-assignment'))->assertOk()
            ->assertSee('Driver Assignments')->assertSee('Assignments list')->assertSee('Add driver assignment');
        $this->post(backpack_url('driver-assignment/search'), [
            'draw' => 1, 'start' => 0, 'length' => 10, 'search' => ['value' => 'Nyam'],
        ])->assertOk()->assertSee('Daisy Nyam')->assertSee('person-avatar--initials');

        $driver->update(['profile_photo' => 'person-photos/driver.jpg']);
        $this->post(backpack_url('driver-assignment/search'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('Daisy Nyam')->assertSee('person-avatar')->assertSee('person-photos');
    }

    public function test_invalid_driver_and_period_are_rejected(): void
    {
        $passenger = $this->personWithRole('PSG');
        $vehicle = $this->vehicle('BUS-1');
        $route = TransportRoute::create(['name' => 'Town', 'status' => 'active']);
        $this->actingAs($this->admin(), 'backpack');

        $this->post(backpack_url('driver-assignment'), array_merge(
            $this->assignmentData($passenger, $vehicle, $route), ['ends_at' => '2026-12-07T08:00']
        ))->assertSessionHasErrors(['person_id', 'ends_at']);
        $this->assertDatabaseCount('driver_assignments', 0);
    }

    public function test_non_admin_cannot_manage_assignments(): void
    {
        $user = User::factory()->create(['person_id' => $this->personWithRole('DRV')->id]);
        $this->actingAs($user, 'backpack');
        $this->get(backpack_url('driver-assignment'))->assertForbidden();
        $this->post(backpack_url('driver-assignment'), [])->assertForbidden();
    }
}
