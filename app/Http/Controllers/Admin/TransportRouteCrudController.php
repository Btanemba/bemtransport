<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TransportRouteRequest;
use App\Models\PassType;
use App\Models\Stop;
use App\Models\TransportRoute;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Facades\DB;
use Prologue\Alerts\Facades\Alert;

class TransportRouteCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation {
        destroy as protected backpackDestroy;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        CRUD::setModel(TransportRoute::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/transport-route');
        CRUD::setEntityNameStrings('route', 'routes');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.transport.list');
         CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::with('routeStops.stop');
        CRUD::column('name');
        CRUD::column('code');
        CRUD::column('itinerary')->label('Stops')->type('text')->orderable(false)->searchLogic(false);
        CRUD::column('coverage_label')->label('Coverage')->type('text')->orderable(false)->searchLogic(false);
        CRUD::column('status')->type('select_from_array')->options(TransportRoute::STATUSES);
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
        CRUD::setValidation(TransportRouteRequest::class);
        CRUD::field('name')->type('text');
        CRUD::field('code')->type('text');
        CRUD::field('coverage')->label('Route coverage')->type('select_from_array')
            ->options(PassType::COVERAGE_OPTIONS)->allows_null(true)
            ->hint('City routes are covered by both City and County passes. County routes are covered by County passes.');
        CRUD::field('status')->type('select_from_array')->options(TransportRoute::STATUSES)->default('active');
        CRUD::field('stop_ids')->label('Stops')->type('route_stops')->stops(Stop::orderBy('name')->get());
        CRUD::field('schedule')->label('Departure schedule')->type('route_schedule');
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function store()
    {
        return $this->saveRoute(false);
    }

    public function update()
    {
        return $this->saveRoute(true);
    }

    public function destroy($id)
    {
        $this->crud->hasAccessOrFail('delete');
        if (TransportRoute::findOrFail($id)->passTypes()->exists()) {
            return response()->json(['message' => 'This route is used by a pass type and cannot be deleted.'], 409);
        }

        return $this->backpackDestroy($id);
    }

    private function saveRoute(bool $updating)
    {
        $this->crud->hasAccessOrFail($updating ? 'update' : 'create');
        $request = $this->crud->validateRequest();
        $this->crud->registerFieldEvents();
        $input = $this->crud->getStrippedSaveRequest($request);
        $stopIds = $input['stop_ids'];
        $stopNames = $request->input('stop_names', []);
        $travelMinutes = array_values((array) $request->input('travel_minutes', []));
        $schedule = $request->input('schedule');
        unset($input['stop_ids'], $input['schedule']);

        $item = DB::transaction(function () use ($updating, $input, $stopIds, $stopNames, $travelMinutes, $schedule) {
            if ($updating) {
                TransportRoute::whereKey($this->crud->getCurrentEntryId())->lockForUpdate()->firstOrFail();
                $item = $this->crud->update($this->crud->getCurrentEntryId(), $input);
                $item->routeStops()->delete();
            } else {
                $item = $this->crud->create($input);
            }

            foreach (array_values($stopIds) as $position => $stopId) {
                if ($stopId === 'new') {
                    $stopId = Stop::create(['name' => trim($stopNames[$position])])->getKey();
                }
                $minutes = $travelMinutes[$position] ?? null;
                $item->routeStops()->create([
                    'stop_id' => $stopId,
                    'position' => $position + 1,
                    'travel_minutes' => ($position === 0 || $minutes === null || $minutes === '') ? null : (int) $minutes,
                ]);
            }

            if ($schedule !== null) {
                $item->departures()->delete();
                foreach (['mon_sat', 'sunday'] as $dayGroup) {
                    $period = $schedule[$dayGroup];
                    if ($period['status'] === 'no_service') {
                        $item->departures()->create(['day_group' => $dayGroup, 'departure_time' => null]);
                    } elseif ($period['status'] === 'departures') {
                        foreach ($period['times'] as $time) {
                            $item->departures()->create(['day_group' => $dayGroup, 'departure_time' => $time]);
                        }
                    }
                }
            }

            return $item;
        });

        $this->data['entry'] = $this->crud->entry = $item;
        Alert::success(trans($updating ? 'backpack::crud.update_success' : 'backpack::crud.insert_success'))->flash();
        $this->crud->setSaveAction();

        return $this->crud->performSaveAction($item->getKey());
    }
}
