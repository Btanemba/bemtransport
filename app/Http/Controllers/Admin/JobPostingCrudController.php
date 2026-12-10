<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\JobPostingRequest;
use App\Models\JobPosting;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class JobPostingCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class JobPostingCrudController extends BaseCrudController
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

        CRUD::setModel(\App\Models\JobPosting::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/job-posting');
        CRUD::setEntityNameStrings('job posting', 'job postings');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::setListView('admin.job-postings.list');
        CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::column('title')->type('text');
        CRUD::column('department')->type('text');
        CRUD::column('location')->type('text');
        CRUD::addColumn([
            'name' => 'employment_type',
            'label' => 'Employment type',
            'type' => 'select_from_array',
            'options' => JobPosting::EMPLOYMENT_TYPES,
        ]);
        CRUD::column('closes_at')->label('Closes')->type('date');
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
        $statusCounts = JobPosting::query()
            ->selectRaw('is_active, count(*) as total')
            ->groupBy('is_active')
            ->pluck('total', 'is_active');

        $openCount = JobPosting::open()->count();

        return $this->backpackIndex()->with(compact('statusCounts', 'openCount'));
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(JobPostingRequest::class);
        CRUD::field('title')->type('text')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('department')->type('text')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('location')->type('text')->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('employment_type')->label('Employment type')->type('select_from_array')
            ->options(JobPosting::EMPLOYMENT_TYPES)
            ->wrapper(['class' => 'form-group col-md-6']);
        CRUD::field('description')->type('textarea')
            ->hint('What the role involves and what the successful candidate will do.');
        CRUD::field('requirements')->type('textarea')
            ->hint('Qualifications, experience and skills. One per line.');
        CRUD::field('salary_range')->label('Salary range')->type('text')
            ->hint('e.g. USD 800 – 1,200 / month')
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('application_email')->label('Application email')->type('email')
            ->hint('New applications from the website are emailed to this address. Leave empty to use the default company address.')
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('closes_at')->label('Application deadline')->type('date')
            ->hint('Leave empty for an open-ended posting.')
            ->wrapper(['class' => 'form-group col-md-4']);
        CRUD::field('is_active')->label('Active')->type('checkbox')->default(true);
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
