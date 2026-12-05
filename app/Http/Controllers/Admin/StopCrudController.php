<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StopRequest;
use App\Models\Stop;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class StopCrudController extends BaseCrudController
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
        CRUD::setModel(Stop::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/stop');
        CRUD::setEntityNameStrings('stop', 'stops');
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

        CRUD::column('name');
        CRUD::column('location');
         $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(StopRequest::class);
        CRUD::field('name')->type('text');
        CRUD::field('location')->type('text');
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    protected function setupShowOperation()
    {
        $this->setupListOperation();
    }

    public function destroy($id)
    {
        $this->crud->hasAccessOrFail('delete');
        if (Stop::findOrFail($id)->routeStops()->exists()) {
            return response()->json(['message' => 'This stop is used by a route and cannot be deleted.'], 409);
        }

        return $this->backpackDestroy($id);
    }
}
