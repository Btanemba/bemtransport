<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BemRoleRequest;
use App\Models\BemRole;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class BemRoleCrudController extends CrudController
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

        CRUD::setModel(BemRole::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/bem-role');
        CRUD::setEntityNameStrings('role', 'roles');
    }

    protected function setupListOperation()
    {
        CRUD::column('code');
        CRUD::column('name');
        CRUD::column('description');
    }

    protected function setupCreateOperation()
    {
        CRUD::setValidation(BemRoleRequest::class);
        CRUD::field('code')->type('text');
        CRUD::field('name')->type('text');
        CRUD::field('description')->type('textarea');
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function destroy($id)
    {
        $role = BemRole::findOrFail($id);
        abort_if(strtoupper($role->code) === 'ADM' && ! backpack_user()?->hasAdministratorRole(), 403);

        return $this->backpackDestroy($id);
    }
}
