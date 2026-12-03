<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\PassType;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessControlTest extends TestCase
{
    use RefreshDatabase;

    private function passengerUser(): User
    {
        $person = Person::create(['first_name' => 'Pat', 'last_name' => 'Rider', 'phone' => '0770000001']);
        $psg = BemRole::firstOrCreate(['code' => 'PSG'], ['name' => 'Passenger', 'description' => '']);
        $person->bemRoles()->attach($psg->id);

        return User::factory()->create(['person_id' => $person->id]);
    }

    private function adminUser(): User
    {
        $person = Person::create(['first_name' => 'Ada', 'last_name' => 'Min', 'phone' => '0770000002']);
        $adm = BemRole::firstOrCreate(['code' => 'ADM'], ['name' => 'Administrator', 'description' => '']);
        $person->bemRoles()->attach($adm->id);

        return User::factory()->create(['person_id' => $person->id]);
    }

    public function test_passenger_cannot_access_admin_cruds_even_by_url(): void
    {
        $user = $this->passengerUser();

        foreach (['bem-role', 'bem-role/create', 'pass-type', 'pass-type/create', 'rfid-card', 'person', 'person/create', 'edit-account-info'] as $path) {
            $this->actingAs($user, 'backpack')
                ->get(backpack_url($path))
                ->assertForbidden();
        }
    }

    public function test_passenger_cannot_edit_or_update_another_person(): void
    {
        $user = $this->passengerUser();
        $other = Person::create(['first_name' => 'Other', 'last_name' => 'Person', 'phone' => '0770000009']);

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('person/' . $other->id . '/edit'))
            ->assertForbidden();

        $this->actingAs($user, 'backpack')
            ->put(backpack_url('person/' . $other->id), ['first_name' => 'Hacked'])
            ->assertForbidden();

        $this->assertSame('Other', $other->fresh()->first_name);
    }

    public function test_passenger_can_still_edit_their_own_profile(): void
    {
        $user = $this->passengerUser();

        $this->actingAs($user, 'backpack')
            ->get(backpack_url('person/' . $user->person_id . '/edit'))
            ->assertOk();
    }

    public function test_passenger_menu_hides_admin_items(): void
    {
        $user = $this->passengerUser();

        $response = $this->actingAs($user, 'backpack')
            ->get(route('backpack.dashboard'))
            ->assertOk();

        $response->assertDontSee('Pass types')
            ->assertDontSee('Bus cards')
            ->assertDontSee(trans('backpack::base.my_account'))
            ->assertSee('My profile');
        $this->assertStringNotContainsString(backpack_url('bem-role'), $response->getContent());
        $this->assertStringNotContainsString(backpack_url('pass-type'), $response->getContent());
    }

    public function test_admin_still_has_full_access(): void
    {
        $user = $this->adminUser();
        PassType::create(['name' => 'Day pass', 'code' => 'DAY', 'price' => 1, 'currency' => 'LRD', 'duration_hours' => 24, 'is_active' => true]);

        foreach (['bem-role', 'pass-type', 'person', 'rfid-card', 'edit-account-info'] as $path) {
            $this->actingAs($user, 'backpack')
                ->get(backpack_url($path))
                ->assertOk();
        }
    }
}
