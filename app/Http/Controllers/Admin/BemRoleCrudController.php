<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BemRoleRequest;
use App\Models\BemRole;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class BemRoleCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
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
        CRUD::setListView('admin.bem-roles.list');
        CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::column('code');
        CRUD::column('name');
        CRUD::column('description');
        $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $roleStats = BemRole::query()
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN UPPER(code) = 'ADM' THEN 1 ELSE 0 END) as admin_count")
            ->first();

        return $this->backpackIndex()->with(compact('roleStats'));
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
