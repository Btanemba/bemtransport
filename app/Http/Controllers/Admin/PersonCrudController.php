<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PersonRequest;
use App\Models\BemRole;
use App\Models\Person;
use App\Notifications\AccountStatusUpdated;
use App\Notifications\SetPasswordInvitation;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Prologue\Alerts\Facades\Alert;

/**
 * Class PersonCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PersonCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation {
        update as protected backpackUpdate;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Person::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/person');
        CRUD::setEntityNameStrings('person', 'people');

        // Non-admin users (e.g. passengers) may only edit their own profile:
        // no list/create/delete/show, and no other person's edit/update URL.
        if (! backpack_user()?->hasAdministratorRole()) {
            CRUD::denyAccess(['list', 'create', 'delete', 'show']);

            $requestedId = request()->route('id');
            abort_if($requestedId !== null && (int) $requestedId !== (int) backpack_user()?->person_id, 403);
        }
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::addColumn([
            'name' => 'custom_button',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::setListView('admin.persons.list');

        if ($personId = backpack_user()?->person_id) {
            CRUD::addBaseClause('where', 'persons.id', '!=', $personId);
        }

        $filters = Validator::make(request()->query(), [
            'role_id' => ['nullable', 'integer', 'min:1'],
            'account_status' => ['nullable', Rule::in(array_keys(Person::STATUSES))],
        ])->validate();

        if (! empty($filters['role_id'])) {
            CRUD::addClause('whereHas', 'bemRoles', fn ($query) => $query->where('bem_roles.id', $filters['role_id']));
        }
        if (! empty($filters['account_status'])) {
            CRUD::addClause('where', 'persons.account_status', $filters['account_status']);
        }

        CRUD::column('person')->label('Person')->type('view')->view('admin.persons.column')
            ->orderable(true)
            ->orderLogic(fn ($query, $column, $columnDirection) => $query
                ->orderBy('first_name', $columnDirection)
                ->orderBy('last_name', $columnDirection))
            ->searchLogic(function ($query, $column, $searchTerm) {
                $query->orWhere('first_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('phone', 'like', '%' . $searchTerm . '%');
            });
        CRUD::column('date_of_birth')->label('Date of birth')->type('date');
        CRUD::column('gender')->type('select_from_array')
            ->options(['male' => 'Male', 'female' => 'Female', 'other' => 'Other']);
        CRUD::column('bemRoles')->label('Role')->type('view')->view('admin.persons.column')
            ->orderable(false)->searchLogic(false);
        CRUD::column('account_status')->label('Account')->type('view')->view('admin.persons.column');
        CRUD::with('bemRoles');
        CRUD::addButton('top', 'create', 'view', 'admin.buttons.create-person');
        CRUD::addButton('line', 'review_account', 'view', 'admin.buttons.review-account');
           $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $peopleQuery = Person::query();
        if ($personId = backpack_user()?->person_id) {
            $peopleQuery->whereKeyNot($personId);
        }
        $statusCounts = $peopleQuery
            ->selectRaw('account_status, count(*) as total')
            ->groupBy('account_status')
            ->pluck('total', 'account_status');

        $roles = BemRole::orderBy('name')->get(['id', 'name']);

        return $this->backpackIndex()->with(compact('statusCounts', 'roles'));
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        $cityCounties = [
            'Barclayville' => 'Grand Kru',
            'Bensonville' => 'Montserrado',
            'Bopolu' => 'Gbarpolu',
            'Buchanan' => 'Grand Bassa',
            'Careysburg' => 'Montserrado',
            'Cestos City' => 'River Cess',
            'Edina' => 'Grand Bassa',
            'Fish Town' => 'River Gee',
            'Foya' => 'Lofa',
            'Ganta' => 'Nimba',
            'Gbarnga' => 'Bong',
            'Greenville' => 'Sinoe',
            'Harbel' => 'Margibi',
            'Harper' => 'Maryland',
            'Kakata' => 'Margibi',
            'Monrovia' => 'Montserrado',
            'Palala' => 'Bong',
            'Paynesville' => 'Montserrado',
            'Pleebo' => 'Maryland',
            'Robertsport' => 'Grand Cape Mount',
            'Sacleapea' => 'Nimba',
            'Sanniquellie' => 'Nimba',
            'Sasstown' => 'Grand Kru',
            'Tubmanburg' => 'Bomi',
            'Voinjama' => 'Lofa',
            'Yekepa' => 'Nimba',
            'Zorzor' => 'Lofa',
            'Zwedru' => 'Grand Gedeh',
        ];

        CRUD::setValidation(PersonRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('first_name')->type('text')->wrapper(['class' => 'form-group col-md-4'])->tab('General Info');
        CRUD::field('last_name')->type('text')->wrapper(['class' => 'form-group col-md-4'])->tab('General Info');

        CRUD::field('gender')->type('select_from_array')
            ->options(['male' => 'Male', 'female' => 'Female'])
            ->allows_null(true)->wrapper(['class' => 'form-group col-md-4'])->tab('General Info');
        CRUD::field('date_of_birth')->type('long_date')->wrapper(['class' => 'form-group col-md-4'])->tab('General Info');
        CRUD::field('profile_photo')->label('Photo')->type('person_photo')
            ->withFiles([
                'uploader' => \Backpack\CRUD\app\Library\Uploaders\SingleFile::class,
                'disk' => 'local',
                'path' => 'person-photos',
                'temporaryUrl' => true,
                'temporaryUrlExpirationTime' => 5,
                'allowedExtensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
            ])
            ->wrapper(['class' => 'form-group col-md-8'])->tab('General Info');
        CRUD::field('address_spacing')->type('custom_html')->value('<br>')->wrapper(['class' => 'form-group col-12'])->tab('General Info');

        CRUD::field('email')->type('email')->showAsterisk(true)->wrapper(['class' => 'form-group col-md-6'])->tab('General Info');
        CRUD::field('phone')->type('text')->wrapper(['class' => 'form-group col-md-6'])->tab('General Info');

        CRUD::field('address2_spacing')->type('custom_html')->value('<br>')->wrapper(['class' => 'form-group col-12'])->tab('General Info');

        $person = $this->crud->getCurrentEntry();
        $identificationType = old('identification_type', ($person ? $person->identification_type : null) ?? ($person && $person->national_id ? 'national_id' : ($person && $person->passport_number ? 'passport_number' : '')));
        CRUD::field('identification_type')->type('custom_html')
            ->value(view('admin.person-identification', compact('identificationType'))->render())
            ->wrapper(['class' => 'col-12'])->tab('General Info');
        CRUD::field('national_id')->label('National ID')->type('text')
            ->showAsterisk(true)
            ->wrapper(['class' => 'form-group col-md-6', 'style' => $identificationType === 'national_id' ? '' : 'display: none'])->tab('General Info');
        CRUD::field('passport_number')->type('text')
            ->showAsterisk(true)
            ->wrapper(['class' => 'form-group col-md-6', 'style' => $identificationType === 'passport_number' ? '' : 'display: none'])->tab('General Info');
        CRUD::field('id_document')->label('ID document')->type('person_document')
            ->showAsterisk(true)
            ->withFiles([
            'uploader' => \Backpack\CRUD\app\Library\Uploaders\SingleFile::class,
                'disk' => 'local',
                'path' => 'person-id-documents',
                'temporaryUrl' => true,
                'temporaryUrlExpirationTime' => 5,
                'allowedExtensions' => ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp'],
            ])
            ->attributes(['accept' => '.pdf,.jpg,.jpeg,.png,.gif,.webp'])
            ->hint('PDF or image, up to 10 MB.')
            ->wrapper(['class' => 'form-group col-md-12 person-document-field'])->tab('General Info');
         CRUD::field('address3_spacing')->type('custom_html')->value('<br>')->wrapper(['class' => 'form-group col-12'])->tab('General Info');

        CRUD::field('address')->type('text')->wrapper(['class' => 'form-group col-md-3'])->tab('General Info');
        CRUD::field('number')->type('text')->wrapper(['class' => 'form-group col-md-2'])->tab('General Info');
        CRUD::field('city')->type('select_from_array')
        ->options(array_combine(array_keys($cityCounties), array_keys($cityCounties)))
        ->allows_null(true)
        ->wrapper(['class' => 'form-group col-md-3'])->tab('General Info');
        CRUD::field('county')->type('text')->wrapper(['class' => 'form-group col-md-2'])->tab('General Info');

        CRUD::field('country')->type('text')->default('Liberia')->attributes(['readonly' => 'readonly', 'style' => 'background-color: #e9ecef'])->wrapper(['class' => 'form-group col-md-2'])->tab('General Info');
        CRUD::field('city_county_script')->type('custom_html')
            ->value(view('admin.person-city-county', compact('cityCounties'))->render())
            ->wrapper(false);
        CRUD::field('city_county_script')->tab('General Info');

            CRUD::field('bem_role_id')->label('Role')->type('role_readonly')
            ->options(BemRole::orderBy('name')->pluck('name', 'id')->toArray())
            ->default(request()->query('bem_role_id'))
            ->allows_null(true)->wrapper(['class' => 'form-group col-md-12'])->tab('Role');

        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();

        if (! backpack_user()?->hasAdministratorRole()) {
            CRUD::setOperationSetting('backToAllEntriesUrl', route('account.status'));
        }

        $person = $this->crud->getCurrentEntry();

        CRUD::field('bem_role_id')->value($person?->bemRoles()->value('bem_roles.id'));

        CRUD::field('email')
            ->value($person ? $person->user?->email : '')
            ->showAsterisk(false)
            ->attributes([
                'readonly' => 'readonly',
                'disabled' => 'disabled',
                'style' => 'background-color: #e9ecef',
            ]);

        if (backpack_user()?->hasAdministratorRole()) {
            CRUD::field('security')->type('person_security')->tab('Security');
        }
    }

    public function myProfile()
    {
        $person = backpack_user()->person;

        if (! $person) {
            Alert::warning('Your account is not linked to a person profile. Please contact an administrator.')->flash();

            return redirect()->route('backpack.dashboard');
        }

        return redirect(url($this->crud->route . '/' . $person->getKey() . '/edit'));
    }

    public function reviewAccountStatus(Person $person)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        return view('admin.persons.account-status', [
            'person' => $person->load('statusReviewedBy'),
            'statuses' => Person::STATUSES,
        ]);
    }

    public function reviewIdentificationDocument(Person $person)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        abort_unless($person->id_document && Storage::disk('local')->exists($person->id_document), 404);

        return Storage::disk('local')->response($person->id_document, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function updateAccountStatus(\Illuminate\Http\Request $request, Person $person)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        $data = $request->validate([
            'account_status' => ['required', \Illuminate\Validation\Rule::in(array_keys(Person::STATUSES))],
            'status_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $person->forceFill([
            'account_status' => $data['account_status'],
            'status_note' => $data['status_note'] ?? null,
            'status_reviewed_by' => backpack_user()->getAuthIdentifier(),
            'status_reviewed_at' => now(),
        ])->save();

        $user = $person->user;
        if ($user && $user->email) {
            try {
                $user->notify(new AccountStatusUpdated($person->account_status, $person->status_note));
            } catch (\Throwable $exception) {
                report($exception);
                Alert::warning('The status was updated, but the notification email could not be sent.')->flash();

                return redirect(backpack_url('person'));
            }
        }

        Alert::success('Account status updated to "' . Person::STATUSES[$person->account_status] . '".')->flash();

        return redirect(backpack_url('person'));
    }

    public function sendPasswordInvitation(Person $person)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        $this->crud->hasAccessOrFail('update');

        $user = $person->user;
        if (! $user || ! $user->email) {
            Alert::error('This person does not have a user account with an email address.')->flash();

            return back();
        }

        $broker = Password::broker(config('backpack.base.passwords'));

        try {
            $status = $broker->sendResetLink(['email' => $user->email], function ($recipient, $token) {
                $recipient->notify(new SetPasswordInvitation($token));
            });
        } catch (\Throwable $exception) {
            if ($broker instanceof \Illuminate\Auth\Passwords\PasswordBroker) {
                $broker->deleteToken($user);
            }
            report($exception);
            Alert::error('The invitation could not be sent. Check the mail configuration and try again.')->flash();

            return back();
        }

        if ($status === Password::RESET_LINK_SENT) {
            Alert::success('Password setup invitation sent.')->flash();

            return back()->with('password_invitation_sent', $person->getKey());
        } elseif ($status === Password::RESET_THROTTLED) {
            Alert::warning('An invitation was sent recently. Please wait before sending another.')->flash();
        } else {
            Alert::error('The invitation could not be sent.')->flash();
        }

        return back();
    }

    public function store()
    {
        $this->crud->hasAccessOrFail('create');

        $request = $this->crud->validateRequest();
        $this->crud->registerFieldEvents();

        $input = $this->crud->getStrippedSaveRequest($request);
        $email = $input['email'];
        $roleId = $input['bem_role_id'];
        unset($input['email'], $input['bem_role_id']);

        $item = \Illuminate\Support\Facades\DB::transaction(function () use ($input, $email, $roleId) {
            $person = $this->crud->create($input);
            $person->bemRoles()->sync([$roleId]);

            $person->user()->create([
                'name' => $person->first_name . ' ' . $person->last_name,
                'email' => $email,
                'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(32)),
            ]);

            return $person;
        });

        $this->data['entry'] = $this->crud->entry = $item;
        \Prologue\Alerts\Facades\Alert::success(trans('backpack::crud.insert_success'))->flash();
        $this->crud->setSaveAction();

        return $this->crud->performSaveAction($item->getKey());
    }

    public function update()
    {
        return \Illuminate\Support\Facades\DB::transaction(function () {
            $response = $this->backpackUpdate();
            if (backpack_user()->hasAdministratorRole()) {
                $this->crud->entry->bemRoles()->sync([request()->input('bem_role_id')]);
            }

            // Keep the linked user's display name in sync with the person,
            // e.g. replacing the placeholder name set at self-registration.
            $person = $this->crud->entry;
            $person->user?->update(['name' => trim($person->first_name . ' ' . $person->last_name)]);

            // When a passenger updates their own profile after an admin asked
            // for more information, send the account back for review.
            if (
                $person->account_status === Person::STATUS_MORE_INFO
                && (int) backpack_user()?->person_id === (int) $person->getKey()
            ) {
                $person->forceFill(['account_status' => Person::STATUS_PENDING])->save();
            }

            return $response;
        });
    }
}
