<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PassTypeRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class PassTypeCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PassTypeCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        CRUD::setModel(\App\Models\PassType::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/pass-type');
        CRUD::setEntityNameStrings('pass type', 'pass types');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('name')->type('text');
        CRUD::column('code')->type('text');
        CRUD::column('price')->type('number')->decimals(2);
        CRUD::column('currency')->type('text');
        CRUD::column('duration_hours')->label('Duration (hours)')->type('number');
        CRUD::column('is_active')->label('Active')->type('boolean');
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(PassTypeRequest::class);
        CRUD::field('name')->type('text')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('code')->type('text')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('price')->type('number')->attributes(['step' => '0.01', 'min' => '0'])
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('currency')->type('text')->default('USD')->attributes(['maxlength' => 3])
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('duration_hours')->label('Duration (hours)')->type('number')->attributes(['min' => '1', 'step' => '1'])
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('description')->type('textarea');
        CRUD::field('is_active')->label('Active')->type('checkbox')->default(true);
        CRUD::field('created_by')->type('text')->wrapper(['class' => 'form-group col-md-3']);
        CRUD::field('created_at')->type('text')->wrapper(['class' => 'form-group col-md-3']);
        CRUD::field('updated_by')->type('text')->wrapper(['class' => 'form-group col-md-3']);
        CRUD::field('updated_at')->type('text')->wrapper(['class' => 'form-group col-md-3']);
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
    }
}
