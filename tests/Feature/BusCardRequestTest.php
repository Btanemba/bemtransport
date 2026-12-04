<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\CardRequest;
use App\Models\PassType;
use App\Models\Person;
use App\Models\RfidCard;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusCardRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        PassType::create([
            'name' => 'Card', 'code' => 'CARD', 'price' => '7.00', 'currency' => 'USD',
            'duration_hours' => 26280, 'is_active' => true,
        ]);
    }

    private function recordPayment(CardRequest $cardRequest, User $admin): void
    {
        $cardRequest->update(['fee_amount' => '7.00', 'fee_currency' => 'USD']);
        $cardRequest->payment()->create([
            'amount' => '7.00', 'currency' => 'USD', 'method' => 'cash', 'status' => 'confirmed',
            'confirmed_by' => $admin->id, 'confirmed_at' => now(),
        ]);
    }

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

    public function test_passenger_submits_only_for_their_own_profile_and_sees_pending_request(): void
    {
        $user = $this->userWithRole();
        $other = $this->userWithRole();

        $this->actingAs($user, 'backpack')->get(route('bus-card.index'))
            ->assertOk()->assertSee('Request bus card');
        $this->post(route('bus-card.store'), [
            'person_id' => $other->person_id,
            'status' => 'approved',
            'note' => 'My first bus card',
        ])->assertRedirect(route('bus-card.index'));

        $this->assertDatabaseHas('card_requests', [
            'person_id' => $user->person_id, 'status' => 'pending', 'note' => 'My first bus card',
        ]);
        $this->assertDatabaseMissing('card_requests', ['person_id' => $other->person_id]);
        $this->get(route('bus-card.index'))->assertOk()->assertSee('Request pending')->assertSee('My first bus card');
    }

    public function test_duplicate_requests_and_requests_with_an_active_card_are_rejected(): void
    {
        $user = $this->userWithRole();
        $this->actingAs($user, 'backpack')->post(route('bus-card.store'))->assertSessionHasNoErrors();
        $this->post(route('bus-card.store'))->assertSessionHasErrors('note');
        $this->assertSame(1, CardRequest::count());

        CardRequest::query()->update(['status' => 'rejected']);
        RfidCard::create(['person_id' => $user->person_id, 'card_number' => '001', 'card_uid' => 'UID001', 'status' => 'active', 'issued_at' => now()]);
        $this->post(route('bus-card.store'))->assertSessionHasErrors('note');
        $this->assertSame(1, CardRequest::count());
    }

    public function test_passenger_history_and_card_details_are_private(): void
    {
        $user = $this->userWithRole();
        $other = $this->userWithRole();
        $other->person->cardRequests()->create(['note' => 'Private other passenger note']);
        RfidCard::create(['person_id' => $other->person_id, 'card_number' => 'PRIVATE-CARD', 'card_uid' => 'PRIVATE-UID', 'status' => 'active', 'issued_at' => now()]);
        RfidCard::create(['person_id' => $user->person_id, 'card_number' => 'MY-CARD', 'card_uid' => 'MY-UID', 'status' => 'active', 'issued_at' => now()]);

        $this->actingAs($user, 'backpack')->get(route('bus-card.index'))
            ->assertOk()->assertSee('MY-CARD')->assertSee('MY-UID')
            ->assertDontSee('PRIVATE-CARD')->assertDontSee('Private other passenger note')
            ->assertDontSee('Request bus card');
    }

    public function test_guests_and_passengers_cannot_process_requests(): void
    {
        $this->get(route('bus-card.index'))->assertRedirect();
        $this->post(route('bus-card.store'))->assertRedirect();
        $user = $this->userWithRole();
        $cardRequest = $user->person->cardRequests()->create();

        $this->actingAs($user, 'backpack')->get(backpack_url('card-request'))->assertForbidden();
        $this->post(backpack_url('card-request/search'))->assertForbidden();
        $this->get(route('card-request.allocate', $cardRequest))->assertForbidden();
        $this->post(route('card-request.reject', $cardRequest))->assertForbidden();
        $this->assertSame('pending', $cardRequest->fresh()->status);
    }

    public function test_notes_are_validated_and_missing_profiles_cannot_submit(): void
    {
        $user = $this->userWithRole();
        $this->actingAs($user, 'backpack')->post(route('bus-card.store'), ['note' => str_repeat('x', 1001)])
            ->assertSessionHasErrors('note');
        $this->assertSame(0, CardRequest::count());

        $this->actingAs(User::factory()->create(), 'backpack')->post(route('bus-card.store'))->assertForbidden();
    }

    public function test_administrator_can_review_reject_and_passenger_can_request_again(): void
    {
        $passenger = $this->userWithRole();
        $cardRequest = $passenger->person->cardRequests()->create(['note' => 'Please allocate a card']);
        $cardRequest->forceFill(['payment_exempt' => true])->save();
        $admin = $this->userWithRole('ADM');

        $this->actingAs($admin, 'backpack')->get(backpack_url('card-request'))
            ->assertOk()->assertSee('Bus Card Requests (1)');
        $this->post(backpack_url('card-request/search'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('Please allocate a card')->assertSee('Allocate card')->assertSee('Reject');
        $this->post(route('card-request.reject', $cardRequest))->assertRedirect(backpack_url('card-request'));
        $cardRequest->refresh();
        $this->assertSame('rejected', $cardRequest->status);
        $this->assertSame($admin->id, $cardRequest->processed_by);
        $this->assertNotNull($cardRequest->processed_at);
        $this->post(route('card-request.reject', $cardRequest))->assertNotFound();

        $this->actingAs($passenger, 'backpack')->get(route('bus-card.index'))->assertOk()->assertSee('Rejected');
        $this->post(route('bus-card.store'))->assertSessionHasNoErrors();
        $this->assertSame(2, $passenger->person->cardRequests()->count());
    }

    public function test_requests_default_to_the_current_month_and_can_be_filtered_by_month(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));
        $admin = $this->userWithRole('ADM');
        $november = $this->userWithRole()->person->cardRequests()->create(['note' => 'November request']);
        $november->forceFill(['created_at' => '2026-11-30 23:59:59'])->save();
        $december = $this->userWithRole()->person->cardRequests()->create(['note' => 'December request']);
        $december->forceFill(['created_at' => '2026-12-01 00:00:00'])->save();
        $january = $this->userWithRole()->person->cardRequests()->create(['note' => 'January request']);
        $january->forceFill(['created_at' => '2027-01-01 00:00:00'])->save();

        $this->actingAs($admin, 'backpack')->get(backpack_url('card-request'))
            ->assertOk()->assertSee('Requests in December 2026')->assertSee('value="2026-12"', false)
            ->assertSee('.requests-hero', false);
        $this->post(backpack_url('card-request/search'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('December request')->assertDontSee('November request')->assertDontSee('January request');
        $this->get(backpack_url('card-request') . '?month=2026-11')
            ->assertOk()->assertSee('Requests in November 2026');
        $this->post(backpack_url('card-request/search') . '?month=2026-11', ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('November request')->assertDontSee('December request');
        $this->post(backpack_url('card-request/search') . '?month=2026-12', [
            'draw' => 1, 'start' => 0, 'length' => 10, 'search' => ['value' => 'November request'],
        ])->assertOk()->assertDontSee('November request')->assertDontSee('December request');
        $this->travelTo(Carbon::parse('2027-01-15 12:00:00'));
        $this->post(backpack_url('card-request/search'), ['draw' => 1, 'start' => 0, 'length' => 10])
            ->assertOk()->assertSee('January request')->assertDontSee('December request');
        $this->get(backpack_url('card-request') . '?month=2026-13')->assertSessionHasErrors('month');
    }

    public function test_monthly_cash_totals_use_payment_dates_and_keep_currencies_separate(): void
    {
        $this->travelTo(Carbon::parse('2026-12-15 12:00:00'));
        $admin = $this->userWithRole('ADM');
        $olderRequest = $this->userWithRole()->person->cardRequests()->create();
        $olderRequest->forceFill(['created_at' => '2026-11-01 10:00:00'])->save();
        $olderRequest->payment()->create([
            'amount' => '7.00', 'currency' => 'USD', 'method' => 'cash', 'status' => 'confirmed',
            'confirmed_by' => $admin->id, 'confirmed_at' => '2026-12-01 00:00:00',
        ]);
        $decemberRequest = $this->userWithRole()->person->cardRequests()->create();
        $decemberRequest->payment()->create([
            'amount' => '500.00', 'currency' => 'LRD', 'method' => 'cash', 'status' => 'confirmed',
            'confirmed_by' => $admin->id, 'confirmed_at' => '2026-12-31 23:59:59',
        ]);
        $laterPayment = $this->userWithRole()->person->cardRequests()->create();
        $laterPayment->payment()->create([
            'amount' => '99.00', 'currency' => 'USD', 'method' => 'cash', 'status' => 'confirmed',
            'confirmed_by' => $admin->id, 'confirmed_at' => '2027-01-01 00:00:00',
        ]);
        $unconfirmed = $this->userWithRole()->person->cardRequests()->create();
        $unconfirmed->payment()->create([
            'amount' => '50.00', 'currency' => 'USD', 'method' => 'cash', 'status' => 'pending',
            'confirmed_by' => $admin->id, 'confirmed_at' => '2026-12-10 12:00:00',
        ]);

        $this->actingAs($admin, 'backpack')->get(backpack_url('card-request') . '?month=2026-12')
            ->assertOk()->assertSee('USD 7.00')->assertSee('LRD 500.00')->assertDontSee('USD 99.00')->assertDontSee('USD 57.00')
            ->assertSee('Confirmed cash payments by payment date');
        $this->get(backpack_url('card-request') . '?month=2027-01')
            ->assertOk()->assertSee('USD 99.00')->assertDontSee('USD 7.00');
    }

    public function test_allocation_prefills_passenger_and_active_save_approves_only_their_request(): void
    {
        $passenger = $this->userWithRole();
        $cardRequest = $passenger->person->cardRequests()->create();
        $otherRequest = $this->userWithRole()->person->cardRequests()->create();
        $admin = $this->userWithRole('ADM');
        $allocationUrl = backpack_url('rfid-card/create') . '?person_id=' . $passenger->person_id;
        $this->recordPayment($cardRequest, $admin);

        $this->actingAs($admin, 'backpack')->get(route('card-request.allocate', $cardRequest))
            ->assertRedirect($allocationUrl);
        $response = $this->get($allocationUrl)->assertOk();
        $this->assertMatchesRegularExpression('/value="' . $passenger->person_id . '"[^>]*selected/', $response->getContent());
        $this->assertMatchesRegularExpression('/value="active"[^>]*selected/', $response->getContent());

        $this->post(backpack_url('rfid-card'), [
            'person_id' => $passenger->person_id, 'card_number' => 'BUS001', 'card_uid' => 'UID001', 'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $card = RfidCard::where('card_number', 'BUS001')->firstOrFail();
        $cardRequest->refresh();
        $this->assertSame('approved', $cardRequest->status);
        $this->assertSame($card->id, $cardRequest->rfid_card_id);
        $this->assertSame($admin->id, $cardRequest->processed_by);
        $this->assertNotNull($cardRequest->processed_at);
        $this->assertSame('pending', $otherRequest->fresh()->status);
        $this->get(route('card-request.allocate', $cardRequest))->assertNotFound();
        $this->actingAs($passenger, 'backpack')->get(route('bus-card.index'))
            ->assertOk()->assertSee('BUS001')->assertSee('Approved');
    }

    public function test_assigning_existing_stock_card_also_approves_request(): void
    {
        $passenger = $this->userWithRole();
        $cardRequest = $passenger->person->cardRequests()->create();
        $admin = $this->userWithRole('ADM');
        $card = RfidCard::create(['card_number' => 'STOCK001', 'card_uid' => 'STOCKUID', 'status' => 'unassigned']);
        $this->recordPayment($cardRequest, $admin);

        $this->actingAs($admin, 'backpack')->put(backpack_url('rfid-card/' . $card->id), [
            'person_id' => $passenger->person_id, 'card_number' => $card->card_number,
            'card_uid' => $card->card_uid, 'status' => 'active',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame('approved', $cardRequest->fresh()->status);
        $this->assertSame($card->id, $cardRequest->fresh()->rfid_card_id);
        $this->assertSame($passenger->person_id, $card->fresh()->person_id);
    }

    public function test_failed_or_non_active_card_save_does_not_approve_request(): void
    {
        $passenger = $this->userWithRole();
        $cardRequest = $passenger->person->cardRequests()->create();
        $admin = $this->userWithRole('ADM');

        $this->actingAs($admin, 'backpack')->post(backpack_url('rfid-card'), [
            'person_id' => $passenger->person_id, 'status' => 'active',
        ])->assertSessionHasErrors(['card_number', 'card_uid']);
        $this->assertSame('pending', $cardRequest->fresh()->status);
        $this->assertSame(0, RfidCard::count());

        $this->post(backpack_url('rfid-card'), [
            'person_id' => $passenger->person_id, 'card_number' => 'LOST', 'card_uid' => 'LOSTUID',
            'status' => 'lost', 'issued_at' => now()->toDateTimeString(),
        ])->assertSessionHasNoErrors();
        $this->assertSame('pending', $cardRequest->fresh()->status);
    }
}
