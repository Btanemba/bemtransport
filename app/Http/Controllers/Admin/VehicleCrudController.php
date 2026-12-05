<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\VehicleRequest;
use App\Models\Vehicle;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class VehicleCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class VehicleCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        CRUD::setModel(Vehicle::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/vehicle');
        CRUD::setEntityNameStrings('vehicle', 'vehicles');
    }

    protected function setupListOperation()
    {
        CRUD::setListView('admin.vehicles.list');
         CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);

    
        CRUD::column('photos')->label('Photo')->type('view')->view('admin.vehicles.photos')
            ->orderable(false)->searchLogic(false);
        CRUD::column('vehicle_number')->label('Vehicle number');
        CRUD::column('registration_plate')->label('Plate');
        CRUD::column('make');
        CRUD::column('model');
        CRUD::column('type')->type('select_from_array')->options(Vehicle::TYPES);
        CRUD::column('seating_capacity')->label('Seats')->type('number');
        CRUD::column('status')->type('select_from_array')->options(Vehicle::STATUSES);
         $this->crud->removeButton('create');
         $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $statusCounts = Vehicle::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalSeats = Vehicle::query()
            ->where('status', 'active')
            ->sum('seating_capacity');

        return $this->backpackIndex()->with(compact('statusCounts', 'totalSeats'));
    }


    protected function setupShowOperation()
    {
        $this->setupListOperation();
        CRUD::column('vin')->label('VIN');
        CRUD::column('year')->type('number');
        CRUD::column('standing_capacity')->label('Standing capacity')->type('number');
        CRUD::column('insurance_expires_at')->label('Insurance expires')->type('date');
        CRUD::column('inspection_due_at')->label('Inspection due')->type('date');
        CRUD::column('notes');
        CRUD::column('creator')->label('Created by')->type('select')
            ->entity('creator')->model(\App\Models\User::class)->attribute('name');
        CRUD::column('updater')->label('Updated by')->type('select')
            ->entity('updater')->model(\App\Models\User::class)->attribute('name');
        CRUD::column('created_at')->type('datetime');
        CRUD::column('updated_at')->type('datetime');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(VehicleRequest::class);

        CRUD::field('identity_heading')->type('custom_html')->value('<h3 class="h4 mb-3">Identification</h3>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('vehicle_number')->label('Vehicle number')->type('text')
            ->hint('Internal fleet number, e.g. BEM-001.')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('registration_plate')->label('Registration plate')->type('text')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('vin')->label('VIN')->type('text')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);

        CRUD::field('details_heading')->type('custom_html')->value('<h3 class="h4 mt-2 mb-3">Vehicle details</h3>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('make')->type('text')->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('model')->type('text')->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('year')->type('number')->attributes(['min' => '1950', 'max' => (string) (now()->year + 1), 'step' => '1'])
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('type')->type('select_from_array')->options(Vehicle::TYPES)->default('bus')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('seating_capacity')->label('Seating capacity')->type('number')
            ->attributes(['min' => '1', 'step' => '1'])
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('standing_capacity')->label('Standing capacity')->type('number')
            ->attributes(['min' => '0', 'step' => '1'])
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('photos')->label('Photos')->type('vehicle_photos')
            ->withFiles([
                'uploader' => \Backpack\CRUD\app\Library\Uploaders\MultipleFiles::class,
                'disk' => 'public',
                'path' => 'vehicle-photos',
            ])
            ->attributes(['accept' => '.jpg,.jpeg,.png,.gif,.webp'])
            ->hint('Images up to 5 MB each.')
            ->wrapper(['class' => 'form-group col-md-12 mb-3']);

        CRUD::field('operations_heading')->type('custom_html')->value('<h3 class="h4 mt-2 mb-3">Operations &amp; compliance</h3>')
            ->wrapper(['class' => 'col-12']);
        CRUD::field('status')->type('select_from_array')->options(Vehicle::STATUSES)->default('active')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('insurance_expires_at')->label('Insurance expires')->type('date')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('inspection_due_at')->label('Inspection due')->type('date')
            ->wrapper(['class' => 'form-group col-md-4 mb-3']);
        CRUD::field('notes')->type('textarea')->wrapper(['class' => 'form-group col-12 mb-3']);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
