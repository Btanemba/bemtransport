<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\RfidCardRequest;
use App\Models\CardRequest;
use App\Models\Person;
use App\Models\RfidCard;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RfidCardCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation {
        store as protected backpackStore;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation {
        update as protected backpackUpdate;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        CRUD::setModel(RfidCard::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/rfid-card');
        CRUD::setEntityNameStrings('Bus Transport Card', 'Bus Transport Cards');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.rfid-cards.list');
        CRUD::addColumn([
            'name' => 'custom_button',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::column('last_name')->label('Last name')->type('select')->entity('person')->model(Person::class)->attribute('last_name');
        CRUD::column('first_name')->label('First name')->type('select')->entity('person')->model(Person::class)->attribute('first_name');
        CRUD::column('photo')->label('Photo')->type('view')->view('admin.rfid-cards.photo')
            ->orderable(false)->searchLogic(false);
        CRUD::column('card_number')->label('Card number');
        CRUD::column('card_uid')->label('Card UID');
        CRUD::column('issued_at')->label('Issued')->type('datetime');
        CRUD::column('status')->type('select_from_array')->options(RfidCard::STATUSES);
        CRUD::with('person');
        $this->crud->removeButton('create');
        $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $statusCounts = RfidCard::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $this->backpackIndex()->with(compact('statusCounts'));
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(RfidCardRequest::class);
        CRUD::setCreateView('admin.rfid-cards.create');
        $entry = $this->crud->getCurrentEntry();
        $requestedPersonId = null;
        if (! $entry && request()->filled('person_id')) {
            $data = request()->validate(['person_id' => ['required', 'integer', 'exists:persons,id']]);
            $requestedPersonId = $data['person_id'];
        }
        $currentPersonId = $entry ? $entry->person_id : null;
        CRUD::field('card_heading')->type('custom_html')->value('<h3 class="h4 mb-3">Card details</h3>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('person_id')->label('Person')->type('rfid_person')->entity('person')->model(Person::class)->attribute('full_name')->allows_null(true)
            ->default($requestedPersonId)
            ->wrapper(['class' => 'form-group col-12 mb-3'])
            ->options(fn($query) => $query->where(function ($query) use ($currentPersonId) {
                $query->whereDoesntHave('rfidCards', fn($cards) => $cards->where('status', 'active'));
                if ($currentPersonId) {
                    $query->orWhere('id', $currentPersonId);
                }
            })->orderBy('first_name')->orderBy('last_name')->get());
        CRUD::field('card_number')->label('Card number')->type('text')->wrapper(['class' => 'form-group col-md-6 mb-3']);
        CRUD::field('card_uid')->label('Card UID')->type('text')->wrapper(['class' => 'form-group col-md-6 mb-3']);
        CRUD::field('assignment_heading')->type('custom_html')->value('<h3 class="h4 mt-2 mb-3">Assignment</h3>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('status')->type('select_from_array')->options(RfidCard::STATUSES)->default($requestedPersonId ? 'active' : 'unassigned')
            ->wrapper(['class' => 'form-group col-md-6 mb-3']);
        CRUD::field('issued_at')->label('Issued at')->type('datetime')->wrapper(['class' => 'form-group col-md-6 mb-3']);
        CRUD::field('audit_details')->type('custom_html')
            ->value(view('admin.rfid-card-audit', ['card' => $entry ?: null])->render())->wrapper(false);
        CRUD::field('rfid_card_status_script')->type('custom_html')
            ->value(view('admin.rfid-card-status')->render())->wrapper(false);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function store()
    {
        return $this->saveCard(fn() => $this->backpackStore());
    }

    public function update()
    {
        return $this->saveCard(fn() => $this->backpackUpdate());
    }

    private function saveCard(callable $save)
    {
        try {
            return DB::transaction(function () use ($save) {
                // Serialize requests and allocations for the same passenger.
                if (request()->input('status') === 'active' && request()->filled('person_id')) {
                    $data = request()->validate(['person_id' => ['required', 'integer', 'exists:persons,id']]);
                    Person::whereKey($data['person_id'])->lockForUpdate()->firstOrFail();
                }

                $currentId = $this->crud->getCurrentEntryId();
                $existingCard = $currentId ? RfidCard::whereKey($currentId)->lockForUpdate()->first() : null;
                $previousStatus = $existingCard?->status;
                $previousPersonId = $existingCard?->person_id;

                $response = $save();
                $entry = $this->crud->entry;
                $isNewAssignment = $entry && $entry->status === 'active' && $entry->person_id
                    && ! ($previousStatus === 'active' && $previousPersonId == $entry->person_id);
                if ($isNewAssignment) {
                    $cardRequest = CardRequest::pending()->where('person_id', $entry->person_id)->lockForUpdate()->first();
                    if (! $cardRequest || ! $cardRequest->isPaymentSatisfied()) {
                        throw ValidationException::withMessages([
                            'person_id' => 'A pending card request with confirmed payment is required before assigning a card.',
                        ]);
                    }

                    $cardRequest->update([
                        'status' => 'approved',
                        'rfid_card_id' => $entry->getKey(),
                        'processed_by' => backpack_user()->getAuthIdentifier(),
                        'processed_at' => now(),
                    ]);
                }

                return $response;
            });
        } catch (QueryException $exception) {
            $request = request();
            $currentId = $this->crud->getCurrentEntryId();
            foreach (['card_number', 'card_uid'] as $field) {
                if (RfidCard::where($field, strtoupper(trim((string) $request->input($field))))->when($currentId, fn($query) => $query->whereKeyNot($currentId))->exists()) {
                    throw ValidationException::withMessages([$field => 'This value is already in use.']);
                }
            }
            if ($request->input('status') === 'active' && RfidCard::where('person_id', $request->input('person_id'))->where('status', 'active')->when($currentId, fn($query) => $query->whereKeyNot($currentId))->exists()) {
                throw ValidationException::withMessages(['person_id' => 'This person already has an active card.']);
            }
            throw $exception;
        }
    }
}
