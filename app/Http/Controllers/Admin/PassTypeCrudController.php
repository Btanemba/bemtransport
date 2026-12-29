<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PassTypeRequest;
use App\Models\PassType;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Facades\DB;
use Prologue\Alerts\Facades\Alert;

/**
 * Class PassTypeCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PassTypeCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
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
        CRUD::setListView('admin.pass-types.list');
        CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::column('name')->type('text');
        CRUD::column('code')->type('text');
        CRUD::column('price')->type('number')->decimals(2);
        CRUD::column('currency')->type('text');
        CRUD::column('duration_hours')->label('Duration (hours)')->type('number');
        CRUD::column('coverage_label')->label('Coverage')->type('text')->orderable(false)->searchLogic(false);
        CRUD::column('is_active')->label('Active')->type('boolean');
        $this->crud->removeButton('create');
        $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $statusCounts = PassType::query()
            ->selectRaw('is_active, count(*) as total')
            ->groupBy('is_active')
            ->pluck('total', 'is_active');

        return $this->backpackIndex()->with(compact('statusCounts'));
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
        CRUD::field('coverage')->label('Coverage')->type('select_from_array')
            ->options(PassType::COVERAGE_OPTIONS)->allows_null(true)
            ->showAsterisk(true)
            ->hint('Required for travel passes. City covers all city routes; County covers all city and county routes. Not applicable to the bus card fee.');
        CRUD::field('coverage_required_script')->type('custom_html')
            ->value(view('admin.pass-types.coverage-required')->render())->wrapper(false);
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

    public function store()
    {
        return $this->savePassType(false);
    }

    public function update()
    {
        return $this->savePassType(true);
    }

    private function savePassType(bool $updating)
    {
        $this->crud->hasAccessOrFail($updating ? 'update' : 'create');
        $request = $this->crud->validateRequest();
        $this->crud->registerFieldEvents();
        $input = $this->crud->getStrippedSaveRequest($request);
        if ($request->input('code') === 'CARD') {
            $input['coverage'] = null;
        }

        $item = DB::transaction(function () use ($updating, $input) {
            if ($updating) {
                PassType::whereKey($this->crud->getCurrentEntryId())->lockForUpdate()->firstOrFail();
                $item = $this->crud->update($this->crud->getCurrentEntryId(), $input);
            } else {
                $item = $this->crud->create($input);
            }
            return $item;
        });

        $this->data['entry'] = $this->crud->entry = $item;
        Alert::success(trans($updating ? 'backpack::crud.update_success' : 'backpack::crud.insert_success'))->flash();
        $this->crud->setSaveAction();

        return $this->crud->performSaveAction($item->getKey());
    }
}
