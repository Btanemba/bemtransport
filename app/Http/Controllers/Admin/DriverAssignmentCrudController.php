<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\DriverAssignmentRequest;
use App\Models\DriverAssignment;
use App\Models\Person;
use App\Models\TransportRoute;
use App\Models\Vehicle;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DriverAssignmentCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation { store as protected backpackStore; }
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation { update as protected backpackUpdate; }
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        CRUD::setModel(DriverAssignment::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/driver-assignment');
        CRUD::setEntityNameStrings('driver assignment', 'driver assignments');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.driver-assignments.list');
          CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::with(['driver', 'vehicle', 'transportRoute']);
        CRUD::column('driver')->label('Driver')->type('view')->view('admin.driver-assignments.driver')
            ->orderable(false)
            ->searchLogic(function ($query, $column, $searchTerm) {
                $query->orWhereHas('driver', function ($driverQuery) use ($searchTerm) {
                    $driverQuery->where('first_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('last_name', 'like', '%' . $searchTerm . '%');
                });
            });
        CRUD::column('vehicle')->label('Vehicle')->type('select')->entity('vehicle')->attribute('vehicle_number');
        CRUD::column('transportRoute')->label('Route')->type('select')->entity('transportRoute')->attribute('name');
        CRUD::column('starts_at')->label('Start')->type('datetime');
        CRUD::column('ends_at')->label('End')->type('datetime');
        $this->crud->removeButton('create');
         $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    protected function setupShowOperation()
    {
        $this->setupListOperation();
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(DriverAssignmentRequest::class);
        CRUD::setCreateView('admin.driver-assignments.form');
        CRUD::setEditView('admin.driver-assignments.form');
        $drivers = Person::whereHas('bemRoles', fn ($query) => $query->where('code', 'DRV'))
            ->orderBy('first_name')->orderBy('last_name')->get()->pluck('full_name', 'id')->all();
        CRUD::field('assignment_details_heading')->type('custom_html')->value('<h2>Assignment details</h2>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('person_id')->label('Driver')->type('select_from_array')->options($drivers)->allows_null(true)
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('vehicle_id')->label('Vehicle')->type('select_from_array')
            ->options(Vehicle::orderBy('vehicle_number')->pluck('vehicle_number', 'id')->all())->allows_null(true)
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('transport_route_id')->label('Route')->type('select_from_array')
            ->options(TransportRoute::orderBy('name')->pluck('name', 'id')->all())->allows_null(true)
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('assignment_period_heading')->type('custom_html')->value('<h2>Assignment period</h2>')
            ->wrapper(['class' => 'col-12 assignment-period-heading']);
        CRUD::field('starts_at')->label('Start')->type('datetime')->wrapper(['class' => 'form-group col-md-6 mb-3']);
        CRUD::field('ends_at')->label('End')->type('datetime')->wrapper(['class' => 'form-group col-md-6 mb-3']);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function store()
    {
        return $this->saveAssignment(false);
    }

    public function update()
    {
        return $this->saveAssignment(true);
    }

    public function randomAssign()
    {
        $this->crud->hasAccessOrFail('create');

        $start = Carbon::now();
        $end = $start->copy()->addWeek();

        $assigned = DB::transaction(function () use ($start, $end) {
            $busy = DriverAssignment::query()
                ->where('starts_at', '<', $end)->where('ends_at', '>', $start)
                ->lockForUpdate()->get();

            $busyRoutes = $busy->pluck('transport_route_id')->all();
            $busyDrivers = $busy->pluck('person_id')->all();
            $busyVehicles = $busy->pluck('vehicle_id')->all();

            $routes = TransportRoute::where('status', 'active')->whereNotIn('id', $busyRoutes)->get()->shuffle();
            $drivers = Person::whereHas('bemRoles', fn ($query) => $query->where('code', 'DRV'))
                ->whereNotIn('id', $busyDrivers)->pluck('id')->shuffle();
            $vehicles = Vehicle::whereNotIn('id', $busyVehicles)->pluck('id')->shuffle();

            $count = 0;
            foreach ($routes as $route) {
                if ($drivers->isEmpty() || $vehicles->isEmpty()) {
                    break;
                }
                DriverAssignment::create([
                    'person_id' => $drivers->pop(),
                    'vehicle_id' => $vehicles->pop(),
                    'transport_route_id' => $route->id,
                    'starts_at' => $start,
                    'ends_at' => $end,
                ]);
                $count++;
            }

            return $count;
        });

        if ($assigned === 0) {
            \Alert::warning('No assignments created: no unassigned active route with an available driver and vehicle.')->flash();
        } else {
            \Alert::success("Randomly assigned drivers to {$assigned} route(s) for the next 7 days.")->flash();
        }

        return redirect(url($this->crud->route));
    }

    private function saveAssignment(bool $updating)
    {
        $this->crud->hasAccessOrFail($updating ? 'update' : 'create');
        $request = $this->crud->validateRequest();

        return DB::transaction(function () use ($request, $updating) {
            Person::whereKey($request->input('person_id'))->lockForUpdate()->firstOrFail();
            Vehicle::whereKey($request->input('vehicle_id'))->lockForUpdate()->firstOrFail();

            $conflicts = DriverAssignment::query()
                ->where('starts_at', '<', Carbon::parse($request->input('ends_at'))->toDateTimeString())
                ->where('ends_at', '>', Carbon::parse($request->input('starts_at'))->toDateTimeString())
                ->when($updating, fn ($query) => $query->whereKeyNot($this->crud->getCurrentEntryId()))
                ->where(fn ($query) => $query->where('person_id', $request->input('person_id'))
                    ->orWhere('vehicle_id', $request->input('vehicle_id')))
                ->lockForUpdate()->get();

            $errors = [];
            if ($conflicts->contains('person_id', (int) $request->input('person_id'))) {
                $errors['person_id'] = 'This driver already has an assignment during this time.';
            }
            if ($conflicts->contains('vehicle_id', (int) $request->input('vehicle_id'))) {
                $errors['vehicle_id'] = 'This vehicle already has an assignment during this time.';
            }
            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            return $updating ? $this->backpackUpdate() : $this->backpackStore();
        }, 3);
    }
}
