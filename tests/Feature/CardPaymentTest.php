<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\CardRequest;
use App\Models\PassType;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $code): User
    {
        $person = Person::create([
            'first_name' => $code, 'last_name' => 'User', 'phone' => fake()->unique()->numerify('077#######'),
        ]);
        $person->bemRoles()->attach(BemRole::firstOrCreate(['code' => $code], ['name' => $code]));

        return User::factory()->create(['person_id' => $person->id]);
    }

    private function cardFee(): PassType
    {
        return PassType::create([
            'name' => 'Card', 'code' => 'CARD', 'price' => '7.00', 'currency' => 'USD',
            'duration_hours' => 26280, 'is_active' => true,
        ]);
    }

    public function test_request_snapshots_the_active_card_fee_and_staff_records_cash(): void
    {
        $fee = $this->cardFee();
        $passenger = $this->userWithRole('PSG');
        $admin = $this->userWithRole('ADM');

        $this->actingAs($passenger, 'backpack')->get(route('bus-card.index'))->assertSee('USD 7.00');
        $this->post(route('bus-card.store'))->assertSessionHasNoErrors();
        $cardRequest = $passenger->person->cardRequests()->firstOrFail();
        $fee->update(['price' => '10.00']);
        $this->get(route('bus-card.index'))->assertSee('USD 7.00')->assertSee('Awaiting payment');

        $this->actingAs($admin, 'backpack')->get(route('card-request.payment', $cardRequest))
            ->assertOk()->assertSee('USD 7.00');
        $this->post(route('card-request.payment.store', $cardRequest), [
            'reference' => 'RECEIPT-1', 'amount' => '0.01', 'currency' => 'LRD', 'confirmed_by' => $passenger->id,
        ])->assertSessionHasNoErrors()->assertRedirect(backpack_url('card-request'));
        $this->assertDatabaseHas('card_payments', [
            'card_request_id' => $cardRequest->id, 'amount' => '7.00', 'currency' => 'USD',
            'method' => 'cash', 'status' => 'confirmed', 'reference' => 'RECEIPT-1', 'confirmed_by' => $admin->id,
        ]);
        $this->actingAs($passenger, 'backpack')->get(route('bus-card.index'))->assertSee('Paid');
    }

    public function test_missing_inactive_or_zero_card_fee_prevents_new_requests(): void
    {
        $passenger = $this->userWithRole('PSG');
        $this->actingAs($passenger, 'backpack')->post(route('bus-card.store'))->assertSessionHasErrors('note');
        $fee = $this->cardFee();
        $fee->update(['is_active' => false]);
        $this->post(route('bus-card.store'))->assertSessionHasErrors('note');
        $fee->update(['is_active' => true, 'price' => '0.00']);
        $this->post(route('bus-card.store'))->assertSessionHasErrors('note');
        $this->assertSame(0, CardRequest::count());
    }

    public function test_payment_is_admin_only_and_duplicate_payment_and_paid_rejection_are_blocked(): void
    {
        $this->cardFee();
        $passenger = $this->userWithRole('PSG');
        $admin = $this->userWithRole('ADM');
        $this->actingAs($passenger, 'backpack')->post(route('bus-card.store'))->assertSessionHasNoErrors();
        $cardRequest = $passenger->person->cardRequests()->firstOrFail();
        $this->get(route('card-request.payment', $cardRequest))->assertForbidden();
        $this->post(route('card-request.payment.store', $cardRequest))->assertForbidden();
        $this->actingAs($admin, 'backpack')->post(route('card-request.payment.store', $cardRequest))->assertSessionHasNoErrors();
        $this->post(route('card-request.payment.store', $cardRequest))->assertSessionHasErrors('reference');
        $this->post(route('card-request.reject', $cardRequest))->assertStatus(409);
        $this->assertSame('pending', $cardRequest->fresh()->status);
        $this->assertSame(1, $cardRequest->payment()->count());
    }

    public function test_unpaid_request_and_missing_request_cannot_be_allocated_via_create_or_edit(): void
    {
        $this->cardFee();
        $passenger = $this->userWithRole('PSG');
        $other = $this->userWithRole('PSG');
        $admin = $this->userWithRole('ADM');
        $this->actingAs($passenger, 'backpack')->post(route('bus-card.store'))->assertSessionHasNoErrors();
        $cardRequest = $passenger->person->cardRequests()->firstOrFail();
        $stock = RfidCard::create(['card_number' => 'STOCK', 'card_uid' => 'STOCK-UID', 'status' => 'unassigned']);

        $this->actingAs($admin, 'backpack')->get(route('card-request.allocate', $cardRequest))->assertStatus(409);
        $this->post(backpack_url('rfid-card'), [
            'person_id' => $passenger->person_id, 'card_number' => 'NEW', 'card_uid' => 'NEW-UID', 'status' => 'active',
        ])->assertSessionHasErrors('person_id');
        $this->put(backpack_url('rfid-card/' . $stock->id), [
            'person_id' => $other->person_id, 'card_number' => $stock->card_number,
            'card_uid' => $stock->card_uid, 'status' => 'active',
        ])->assertSessionHasErrors('person_id');
        $this->assertDatabaseMissing('rfid_cards', ['card_number' => 'NEW']);
        $this->assertSame('unassigned', $stock->fresh()->status);
        $this->assertSame('pending', $cardRequest->fresh()->status);
    }

    public function test_existing_pending_request_is_exempt_and_existing_active_card_can_be_edited(): void
    {
        $passenger = $this->userWithRole('PSG');
        $other = $this->userWithRole('PSG');
        $admin = $this->userWithRole('ADM');
        $cardRequest = $passenger->person->cardRequests()->create();
        $cardRequest->forceFill(['payment_exempt' => true])->save();
        $existing = RfidCard::create(['person_id' => $other->person_id, 'card_number' => 'OLD', 'card_uid' => 'OLD-UID', 'status' => 'active', 'issued_at' => now()]);

        $this->actingAs($admin, 'backpack')->get(route('card-request.allocate', $cardRequest))->assertRedirect();
        $this->post(backpack_url('rfid-card'), [
            'person_id' => $passenger->person_id, 'card_number' => 'EXEMPT', 'card_uid' => 'EXEMPT-UID', 'status' => 'active',
        ])->assertSessionHasNoErrors();
        $this->assertSame('approved', $cardRequest->fresh()->status);
        $this->put(backpack_url('rfid-card/' . $existing->id), [
            'person_id' => $other->person_id, 'card_number' => 'OLD', 'card_uid' => 'UPDATED-UID', 'status' => 'active',
        ])->assertSessionHasNoErrors();
        $this->assertSame('UPDATED-UID', $existing->fresh()->card_uid);
    }
}
