<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RfidCardAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_card_issue_time_is_set_by_server_and_preserved_on_edit(): void
    {
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $passenger = Person::create(['first_name' => 'Jane', 'last_name' => 'Doe']);
        $passenger->cardRequests()->create()->forceFill(['payment_exempt' => true])->save();

        $this->travelTo(now()->setDate(2026, 12, 2)->setTime(8, 30));
        $this->actingAs($admin, 'backpack')->post('/admin/rfid-card', [
            'person_id' => $passenger->id,
            'card_number' => 'BEM-000001',
            'card_uid' => 'A1B2C3D4',
            'status' => 'active',
            'issued_at' => '2020-01-01 00:00:00',
        ])->assertSessionHasNoErrors();

        $card = RfidCard::where('card_number', 'BEM-000001')->firstOrFail();
        $this->assertSame('2026-12-02 08:30:00', $card->issued_at->toDateTimeString());

        $this->travel(1)->days();
        $this->put('/admin/rfid-card/' . $card->id, [
            'person_id' => $passenger->id,
            'card_number' => $card->card_number,
            'card_uid' => $card->card_uid,
            'status' => 'active',
            'issued_at' => '2030-01-01 00:00:00',
        ])->assertSessionHasNoErrors();
        $this->assertSame('2026-12-02 08:30:00', $card->fresh()->issued_at->toDateTimeString());
    }

    public function test_card_audit_records_the_actual_creator_and_updater(): void
    {
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $firstPerson = Person::create(['first_name' => 'First', 'last_name' => 'Admin']);
        $secondPerson = Person::create(['first_name' => 'Second', 'last_name' => 'Admin']);
        $firstPerson->bemRoles()->attach($role);
        $secondPerson->bemRoles()->attach($role);
        $creator = User::factory()->create(['name' => 'First Admin', 'person_id' => $firstPerson->id]);
        $updater = User::factory()->create(['name' => 'Second Admin', 'person_id' => $secondPerson->id]);

        $this->actingAs($creator, 'backpack')->post('/admin/rfid-card', [
            'card_number' => 'BEM-000001',
            'card_uid' => 'A1B2C3D4',
            'status' => 'unassigned',
            'created_by' => $updater->id,
        ])->assertSessionHasNoErrors();

        $card = RfidCard::where('card_number', 'BEM-000001')->firstOrFail();
        $this->assertSame($creator->id, $card->created_by);

        $this->actingAs($updater, 'backpack')->put('/admin/rfid-card/' . $card->id, [
            'card_number' => $card->card_number,
            'card_uid' => '11223344',
            'status' => 'unassigned',
            'created_by' => $updater->id,
            'updated_by' => $creator->id,
        ])->assertSessionHasNoErrors();

        $card->refresh();
        $this->assertSame('11223344', $card->card_uid);
        $this->assertSame($creator->id, $card->created_by);
        $this->assertSame($updater->id, $card->updated_by);
        $this->get('/admin/rfid-card/' . $card->id . '/edit')->assertOk()
            ->assertSee('Created by')->assertSee('Created at')->assertSee('Updated by')->assertSee('Updated at')
            ->assertSee('First Admin')->assertSee('Second Admin')
            ->assertSee('style="background-color: #e9ecef;" readonly', false);
    }

    public function test_assigning_an_unassigned_card_sets_its_issue_time(): void
    {
        $role = BemRole::create(['name' => 'Administrator', 'code' => 'ADM']);
        $adminPerson = Person::create(['first_name' => 'Admin', 'last_name' => 'User']);
        $adminPerson->bemRoles()->attach($role);
        $admin = User::factory()->create(['person_id' => $adminPerson->id]);
        $passenger = Person::create(['first_name' => 'Jane', 'last_name' => 'Doe']);
        $passenger->cardRequests()->create()->forceFill(['payment_exempt' => true])->save();
        $this->actingAs($admin, 'backpack');
        $card = RfidCard::create(['card_number' => 'BEM-000001', 'card_uid' => 'A1B2C3D4', 'status' => 'unassigned']);

        $this->travelTo(now()->setDate(2026, 12, 3)->setTime(9, 15));
        $this->put('/admin/rfid-card/' . $card->id, [
            'person_id' => $passenger->id,
            'card_number' => $card->card_number,
            'card_uid' => $card->card_uid,
            'status' => 'active',
        ])->assertSessionHasNoErrors();

        $this->assertSame('2026-12-03 09:15:00', $card->fresh()->issued_at->toDateTimeString());
    }
}
