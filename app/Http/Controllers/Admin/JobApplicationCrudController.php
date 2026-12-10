<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\JobApplicationRequest;
use App\Models\JobApplication;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Facades\Storage;

/**
 * Class JobApplicationCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class JobApplicationCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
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

        CRUD::setModel(\App\Models\JobApplication::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/job-application');
        CRUD::setEntityNameStrings('job application', 'job applications');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::setListView('admin.job-applications.list');
            CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::column('name')->label('Applicant')->type('text');
        CRUD::column('email')->type('text');
        CRUD::addColumn([
            'name' => 'jobPosting',
            'label' => 'Position',
            'type' => 'relationship',
            'attribute' => 'title',
        ]);
        CRUD::addColumn([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'select_from_array',
            'options' => JobApplication::STATUSES,
        ]);
        CRUD::column('created_at')->label('Received')->type('datetime');
        CRUD::orderBy('created_at', 'desc');
         $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }


    public function index()
    {
        $statusCounts = JobApplication::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $this->backpackIndex()->with(compact('statusCounts'));
    }

    /**
     * Define what happens when the Show operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-show
     * @return void
     */
    protected function setupShowOperation()
    {
        CRUD::set('show.setFromDb', false);

        CRUD::addColumn([
            'name' => 'jobPosting',
            'label' => 'Position',
            'type' => 'relationship',
            'attribute' => 'title',
        ]);
        CRUD::column('name')->label('Applicant')->type('text');
        CRUD::column('email')->type('text');
        CRUD::column('phone')->type('text');
        CRUD::addColumn([
            'name' => 'cover_letter',
            'label' => 'Cover letter',
            'type' => 'text',
            'limit' => 10000,
        ]);
        CRUD::addColumn([
            'name' => 'cv_path',
            'label' => 'CV',
            'type' => 'closure',
            'escaped' => false,
            'function' => function (JobApplication $entry) {
                if (! $entry->cv_path) {
                    return '-';
                }

                $url = route('job-application.cv', $entry->getKey());

                return '<a href="' . e($url) . '" class="btn btn-sm btn-primary"><i class="la la-download"></i> Download CV</a>';
            },
        ]);
        CRUD::addColumn([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'select_from_array',
            'options' => JobApplication::STATUSES,
        ]);
        CRUD::column('created_at')->label('Received')->type('datetime');
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        CRUD::setValidation(JobApplicationRequest::class);
        CRUD::field('status')->type('select_from_array')
            ->options(JobApplication::STATUSES)
            ->wrapper(['class' => 'form-group col-md-6']);
    }

    /**
     * Stream the applicant's CV to the administrator.
     */
    public function downloadCv($id)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        $application = JobApplication::findOrFail($id);

        abort_unless($application->cv_path && Storage::disk('local')->exists($application->cv_path), 404);

        return Storage::disk('local')->response($application->cv_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
