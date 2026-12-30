<?php

namespace Tests\Feature;

use App\Models\BemRole;
use App\Models\PassType;
use App\Models\PassengerPass;
use App\Models\Person;
use App\Models\User;
use App\Notifications\AccountStatusUpdated;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AccountApprovalTest extends TestCase
{
    use RefreshDatabase;

    public static function identificationTypes(): array
    {
        return [
            'national ID' => ['national_id'],
            'passport' => ['passport_number'],
        ];
    }

    #[DataProvider('identificationTypes')]
    public function test_selected_identification_requires_its_number_and_document(string $type): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();

        $this->actingAs($admin, 'backpack')
            ->from(backpack_url('person/create'))
            ->post(backpack_url('person'), [
                'identification_type' => $type,
                'bem_role_id' => $user->person->bemRoles()->firstOrFail()->id,
            ])
            ->assertSessionHasErrors([$type, 'id_document'])
            ->assertSessionDoesntHaveErrors($type === 'national_id' ? 'passport_number' : 'national_id');
    }

    #[DataProvider('identificationTypes')]
    public function test_identification_document_can_be_uploaded_retained_but_not_removed(string $type): void
    {
        Storage::fake('local');
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();
        $data = $this->profileData($user->person->bemRoles()->firstOrFail()->id);
        $data['identification_type'] = $type;
        unset($data['national_id']);
        $data[$type] = 'IDENTITY-123';
        $url = route('person.update', $user->person_id);

        $this->actingAs($admin, 'backpack')->put($url, $data)
            ->assertSessionDoesntHaveErrors()
            ->assertRedirect();

        $document = $user->person->fresh()->id_document;
        $this->assertNotEmpty($document);
        Storage::disk('local')->assertExists($document);

        unset($data['id_document'], $data['profile_photo']);
        $this->put($url, $data)->assertSessionDoesntHaveErrors()->assertRedirect();
        $this->assertSame($document, $user->person->fresh()->id_document);

        $this->put($url, [...$data, 'id_document' => ''])
            ->assertSessionHasErrors('id_document');
        $this->assertSame($document, $user->person->fresh()->id_document);
        Storage::disk('local')->assertExists($document);
    }

    public function test_deleting_a_person_also_deletes_only_their_linked_user(): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();
        $unlinkedUser = User::factory()->create(['person_id' => null]);

        $this->actingAs($admin, 'backpack')
            ->delete(backpack_url('person/' . $user->person_id))
            ->assertOk();

        $this->assertDatabaseMissing('persons', ['id' => $user->person_id]);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'person_id' => $admin->person_id]);
        $this->assertDatabaseHas('users', ['id' => $unlinkedUser->id, 'person_id' => null]);
    }

    public function test_a_person_without_a_user_can_still_be_deleted(): void
    {
        $person = Person::create([
            'first_name' => 'Passenger',
            'last_name' => 'Rider',
            'phone' => '0770000001',
        ]);

        $person->delete();

        $this->assertDatabaseMissing('persons', ['id' => $person->id]);
    }

    public function test_a_blocked_person_deletion_preserves_the_linked_user(): void
    {
        $user = $this->userWithRole();
        $passType = PassType::create([
            'name' => 'Daily pass',
            'code' => 'DAY',
            'price' => '5.00',
            'currency' => 'USD',
            'duration_hours' => 24,
            'is_active' => true,
        ]);
        PassengerPass::create([
            'person_id' => $user->person_id,
            'pass_type_id' => $passType->id,
            'status' => PassengerPass::STATUS_PENDING_PAYMENT,
            'amount' => '5.00',
            'currency' => 'USD',
            'duration_minutes' => 1440,
        ]);

        $this->expectException(QueryException::class);

        try {
            $user->person->delete();
        } finally {
            $this->assertDatabaseHas('persons', ['id' => $user->person_id]);
            $this->assertDatabaseHas('users', ['id' => $user->id, 'person_id' => $user->person_id]);
        }
    }

    private function userWithRole(string $code = 'PSG', string $accountStatus = Person::STATUS_PENDING): User
    {
        $person = Person::create([
            'first_name' => $code === 'ADM' ? 'Administrator' : 'Passenger',
            'last_name' => 'Rider',
            'phone' => fake()->unique()->numerify('077#######'),
        ]);
        $person->forceFill(['account_status' => $accountStatus])->save();
        $role = BemRole::firstOrCreate(['code' => $code], ['name' => $code, 'description' => '']);
        $person->bemRoles()->attach($role);

        return User::factory()->create(['person_id' => $person->id]);
    }

    private function profileData(int $roleId): array
    {
        return [
            'first_name' => 'New',
            'last_name' => 'Rider',
            'phone' => '0770000001',
            'date_of_birth' => '1990-01-01',
            'gender' => 'female',
            'address' => 'Main Street',
            'number' => '1',
            'city' => 'Monrovia',
            'county' => 'Montserrado',
            'identification_type' => 'national_id',
            'national_id' => 'NATIONAL-123',
            'id_document' => UploadedFile::fake()->create('identity.pdf', 10, 'application/pdf'),
            'profile_photo' => UploadedFile::fake()->createWithContent('photo.png', base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='
            )),
            'bem_role_id' => $roleId,
            '_save_action' => 'save_and_back',
        ];
    }

    public function test_self_registration_creates_a_pending_account(): void
    {
        Notification::fake();
        config(['backpack.base.registration_open' => true]);

        $this->post(route('backpack.auth.register'), [
            'email' => 'newrider@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $person = User::where('email', 'newrider@example.com')->first()->person;
        $this->assertSame(Person::STATUS_PENDING, $person->account_status);
    }

    public function test_completing_a_registered_profile_redirects_to_account_status(): void
    {
        Notification::fake();
        Storage::fake('local');
        config(['backpack.base.registration_open' => true]);
        $this->post(route('backpack.auth.register'), [
            'email' => 'newrider@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);
        $user = User::where('email', 'newrider@example.com')->firstOrFail();
        $user->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($user, 'backpack')->put(route('person.update', $user->person_id), [
            ...$this->profileData($user->person->bemRoles()->firstOrFail()->id),
            '_http_referrer' => route('backpack.auth.register'),
        ])->assertSessionDoesntHaveErrors()->assertRedirect(route('account.status'));

        $this->assertSame('0770000001', $user->person->fresh()->phone);
        $this->actingAs($user->fresh(), 'backpack')->get(route('account.status'))
            ->assertOk()->assertSee('Your account is under review');
    }

    public function test_admin_profile_updates_keep_the_referrer_redirect(): void
    {
        Storage::fake('local');
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();
        $referrer = backpack_url('person');

        $this->actingAs($admin, 'backpack')->put(route('person.update', $user->person_id), [
            ...$this->profileData($user->person->bemRoles()->firstOrFail()->id),
            '_http_referrer' => $referrer,
        ])->assertSessionDoesntHaveErrors()->assertRedirect($referrer);
    }

    public function test_admin_created_people_are_approved_by_default(): void
    {
        $person = Person::create(['first_name' => 'Jane', 'last_name' => 'Doe', 'phone' => '0770000001']);

        $this->assertSame(Person::STATUS_APPROVED, $person->account_status);
    }

    public function test_people_directory_filters_role_and_account_status_together(): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $pendingPassenger = $this->userWithRole('PSG', Person::STATUS_PENDING);
        $approvedPassenger = $this->userWithRole('PSG', Person::STATUS_APPROVED);
        $pendingDriver = $this->userWithRole('DRV', Person::STATUS_PENDING);
        $roleId = $pendingPassenger->person->bemRoles()->firstOrFail()->id;
        $filters = ['role_id' => $roleId, 'account_status' => Person::STATUS_PENDING];

        $this->actingAs($admin, 'backpack')
            ->get(route('person.index', $filters))
            ->assertOk()->assertSee('All roles')->assertSee('All account statuses');

        $data = $this->post(route('person.search', $filters), ['start' => 0, 'length' => 10])
            ->assertOk()->json();
        $this->assertSame(1, $data['recordsFiltered']);
        $this->assertStringContainsString((string) $pendingPassenger->person->phone, json_encode($data['data']));
        $this->assertStringNotContainsString((string) $approvedPassenger->person->phone, json_encode($data['data']));
        $this->assertStringNotContainsString((string) $pendingDriver->person->phone, json_encode($data['data']));

        $this->post(route('person.search', ['role_id' => $roleId]), ['start' => 0, 'length' => 10])
            ->assertOk()->assertJsonPath('recordsFiltered', 2);
        $this->post(route('person.search', ['account_status' => Person::STATUS_PENDING]), ['start' => 0, 'length' => 10])
            ->assertOk()->assertJsonPath('recordsFiltered', 2);
        $this->post(route('person.search'), ['start' => 0, 'length' => 10])
            ->assertOk()->assertJsonPath('recordsFiltered', 3);
    }

    public function test_people_directory_rejects_invalid_filters(): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);

        $this->actingAs($admin, 'backpack')
            ->postJson(route('person.search', ['role_id' => ['invalid']]))
            ->assertUnprocessable();
        $this->postJson(route('person.search', ['account_status' => 'invalid']))
            ->assertUnprocessable();
    }

    public function test_pending_passenger_is_kept_on_the_status_page(): void
    {
        $user = $this->userWithRole();

        $this->actingAs($user, 'backpack')->get(route('backpack.dashboard'))
            ->assertRedirect(route('account.status'));
        $this->get(route('bus-card.index'))->assertRedirect(route('account.status'));
        $this->get(route('account.status'))->assertOk()->assertSee('Your account is under review');
        $this->post(route('bus-card.store'), ['note' => 'Please'])->assertForbidden();
    }

    public function test_approved_passenger_has_full_dashboard_access(): void
    {
        $user = $this->userWithRole('PSG', Person::STATUS_APPROVED);

        $this->actingAs($user, 'backpack')->get(route('backpack.dashboard'))->assertOk();
        // Approved users are sent away from the status page.
        $this->get(route('account.status'))->assertRedirect(route('backpack.dashboard'));
    }

    public function test_non_passengers_are_never_gated_by_account_status(): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_PENDING);

        $this->actingAs($admin, 'backpack')->get(route('backpack.dashboard'))->assertOk();
    }

    public function test_admin_can_update_the_account_status_and_the_passenger_is_notified(): void
    {
        Notification::fake();
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();

        $this->actingAs($admin, 'backpack')
            ->get(route('person.account-status.review', $user->person_id))
            ->assertOk()->assertSee('Review account');

        $this->post(route('person.account-status', $user->person_id), [
            'account_status' => Person::STATUS_APPROVED,
            'status_note' => 'Welcome aboard!',
        ])->assertRedirect(backpack_url('person'));

        $person = $user->person->fresh();
        $this->assertSame(Person::STATUS_APPROVED, $person->account_status);
        $this->assertSame('Welcome aboard!', $person->status_note);
        $this->assertSame($admin->id, $person->status_reviewed_by);
        $this->assertNotNull($person->status_reviewed_at);
        Notification::assertSentTo($user, AccountStatusUpdated::class);
    }

    public function test_admin_can_review_identity_details_and_the_private_document(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('person-id-documents/example.pdf', 'identification document');
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();
        $user->person->update([
            'national_id' => 'NATIONAL-123',
            'passport_number' => 'PASSPORT-456',
            'id_document' => 'person-id-documents/example.pdf',
        ]);

        $this->actingAs($admin, 'backpack')
            ->get(route('person.account-status.review', $user->person_id))
            ->assertOk()->assertSee('NATIONAL-123')->assertSee('PASSPORT-456')
            ->assertSee(route('person.identification-document', $user->person_id))
            ->assertSee('Select a decision')->assertSee('More Information Needed');
        $this->get(route('person.identification-document', $user->person_id))
            ->assertOk()->assertHeader('Cache-Control', 'no-store, private')
            ->assertStreamedContent('identification document');

        $this->actingAs($user, 'backpack')
            ->get(route('person.identification-document', $user->person_id))
            ->assertRedirect(route('account.status'));
        $user->person->forceFill(['account_status' => Person::STATUS_APPROVED])->save();
        $this->actingAs($user->fresh(), 'backpack')
            ->get(route('person.identification-document', $user->person_id))
            ->assertForbidden();
    }

    public function test_review_shows_missing_identity_information(): void
    {
        $admin = $this->userWithRole('ADM', Person::STATUS_APPROVED);
        $user = $this->userWithRole();

        $this->actingAs($admin, 'backpack')->get(route('person.account-status.review', $user->person_id))
            ->assertOk()->assertSee('Not provided')->assertSee('No document uploaded')
            ->assertDontSee(route('person.identification-document', $user->person_id));
        $this->get(route('person.identification-document', $user->person_id))->assertNotFound();
    }

    public function test_pending_accounts_cannot_bypass_approval_with_ajax(): void
    {
        $user = $this->userWithRole();
        $user->person->update(['phone' => null]);

        $this->actingAs($user, 'backpack')
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->post(route('bus-card.store'))
            ->assertForbidden();
        $this->assertDatabaseMissing('card_requests', ['person_id' => $user->person_id]);
    }

    public function test_non_admins_cannot_review_or_update_account_status(): void
    {
        $user = $this->userWithRole('PSG', Person::STATUS_APPROVED);
        $other = $this->userWithRole();

        $this->actingAs($user, 'backpack')
            ->get(route('person.account-status.review', $other->person_id))->assertForbidden();
        $this->post(route('person.account-status', $other->person_id), [
            'account_status' => Person::STATUS_APPROVED,
        ])->assertForbidden();
        $this->assertSame(Person::STATUS_PENDING, $other->person->fresh()->account_status);
    }

    public function test_more_info_status_keeps_the_profile_editable_and_shows_the_note(): void
    {
        $user = $this->userWithRole('PSG', Person::STATUS_MORE_INFO);
        $user->person->forceFill(['status_note' => 'Please upload a clearer ID photo.'])->save();

        $this->actingAs($user, 'backpack')->get(route('account.status'))
            ->assertOk()->assertSee('More information needed')->assertSee('Please upload a clearer ID photo.');
        $this->get(backpack_url('person/' . $user->person_id . '/edit'))->assertOk();
        // Other pages are still gated.
        $this->get(route('bus-card.index'))->assertRedirect(route('account.status'));
    }

    public function test_rejected_passenger_only_sees_the_rejection_page(): void
    {
        $user = $this->userWithRole('PSG', Person::STATUS_REJECTED);

        $this->actingAs($user, 'backpack')->get(route('backpack.dashboard'))
            ->assertRedirect(route('account.status'));
        $this->get(route('account.status'))->assertOk()->assertSee('Your account was not approved');
        // The profile is not editable once rejected.
        $this->get(backpack_url('person/' . $user->person_id . '/edit'))
            ->assertRedirect(route('account.status'));
    }
}
