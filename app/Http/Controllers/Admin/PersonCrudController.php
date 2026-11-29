<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PersonRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class PersonCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PersonCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Person::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/person');
        CRUD::setEntityNameStrings('person', 'people');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::setFromDb(); // set columns from db columns.

        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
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
        CRUD::field('first_name')->type('text')->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('last_name')->type('text')->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('gender')->type('text')->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('date_of_birth')->type('long_date')->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('profile_photo')->type('text')->wrapper(['class' => 'form-group col-md-8']);
        CRUD::field('address_spacing')->type('custom_html')->value('<br>')->wrapper(['class' => 'form-group col-12']);

        CRUD::field('email')->type('email')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('phone')->type('text')->wrapper(['class' => 'form-group col-md-6']);

          CRUD::field('address2_spacing')->type('custom_html')->value('<br>')->wrapper(['class' => 'form-group col-12']);

        CRUD::field('address')->type('text')->wrapper(['class' => 'form-group col-md-3']);
        CRUD::field('number')->type('text')->wrapper(['class' => 'form-group col-md-2']);
        CRUD::field('city')->type('select_from_array')
        ->options(array_combine(array_keys($cityCounties), array_keys($cityCounties)))
        ->allows_null(true)
        ->wrapper(['class' => 'form-group col-md-3']);
        CRUD::field('county')->type('text')->wrapper(['class' => 'form-group col-md-2']);

        CRUD::field('country')->type('text')->default('Liberia')->attributes(['readonly' => 'readonly', 'style' => 'background-color: #e9ecef'])->wrapper(['class' => 'form-group col-md-2']);
        CRUD::field('city_county_script')->type('custom_html')
            ->value(view('admin.person-city-county', compact('cityCounties'))->render())
            ->wrapper(false);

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

        $person = $this->crud->getCurrentEntry();

        CRUD::field('email')
            ->value($person ? $person->user?->email : '')
            ->attributes([
                'readonly' => 'readonly',
                'disabled' => 'disabled',
                'style' => 'background-color: #e9ecef',
            ]);
    }

    public function store()
    {
        $this->crud->hasAccessOrFail('create');

        $request = $this->crud->validateRequest();
        $this->crud->registerFieldEvents();

        $input = $this->crud->getStrippedSaveRequest($request);
        $email = $input['email'];
        unset($input['email']);

        $item = \Illuminate\Support\Facades\DB::transaction(function () use ($input, $email) {
            $person = $this->crud->create($input);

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
}
