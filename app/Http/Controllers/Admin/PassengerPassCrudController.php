<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PassengerPassRequest;
use App\Models\PassType;
use App\Models\PassengerPass;
use App\Models\Person;
use App\Services\PassengerPassService;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Prologue\Alerts\Facades\Alert;

class PassengerPassCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    private function selectedMonth(): Carbon
    {
        $data = request()->validate(['month' => ['nullable', 'date_format:Y-m']]);

        return isset($data['month'])
            ? Carbon::createFromFormat('Y-m', $data['month'])->startOfMonth()
            : now()->startOfMonth();
    }

    private function selectedPassFilters(): array
    {
        return request()->validate([
            'pass_type_id' => [
                'nullable',
                'integer',
                Rule::exists('pass_types', 'id')->where(fn ($query) => $query->where('code', '!=', 'CARD')),
            ],
            'status' => ['nullable', Rule::in(array_keys($this->passStatusOptions()))],
        ]);
    }

    public function setup(): void
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);

        CRUD::setModel(PassengerPass::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/passenger-pass');
        CRUD::setEntityNameStrings('passenger pass', 'passenger passes');
    }

    protected function setupListOperation(): void
    {
        $month = $this->selectedMonth();
        $filters = $this->selectedPassFilters();
        CRUD::setListView('admin.passenger-passes.list');
        CRUD::addBaseClause('where', 'passenger_passes.created_at', '>=', $month);
        CRUD::addBaseClause('where', 'passenger_passes.created_at', '<', $month->copy()->addMonth());
        if (! empty($filters['pass_type_id'])) {
            CRUD::addBaseClause('where', 'passenger_passes.pass_type_id', $filters['pass_type_id']);
        }
        if (! empty($filters['status'])) {
            CRUD::addBaseClause('where', 'passenger_passes.status', $filters['status']);
        }
         CRUD::addColumn([
            'name' => 'custom_button',
            'label' => 'Actions',
            'type' => 'view',
            'view' => 'admin.buttons.custom_button',
            'orderable' => false,
            'searchable' => false,
            'visibleInExport' => false,
        ]);
        CRUD::orderBy('created_at', 'desc');
        CRUD::with(['person', 'passType']);
        CRUD::column('person_id')->label('Passenger')->type('select')->entity('person')
            ->model(Person::class)->attribute('full_name');
        CRUD::column('pass_type_id')->label('Pass')->type('select')->entity('passType')
            ->model(PassType::class)->attribute('name');
        CRUD::column('status')->label('Status')->type('view')->view('admin.passenger-passes.status');
        CRUD::column('amount')->type('number')->decimals(2);
        CRUD::column('currency')->type('text');
        CRUD::column('duration_minutes')->label('Duration (minutes)')->type('number');
        CRUD::column('paid_at')->label('Paid')->type('datetime');
        CRUD::column('starts_at')->label('Starts')->type('datetime');
        CRUD::column('expires_at')->label('Expires')->type('datetime');
        $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $now = now();
        $month = $this->selectedMonth();
        $filters = $this->selectedPassFilters();
        $monthEnd = $month->copy()->addMonth();
        $passesForMonth = fn () => PassengerPass::query()
            ->where('created_at', '>=', $month)
            ->where('created_at', '<', $monthEnd)
            ->when($filters['pass_type_id'] ?? null, fn ($query, $passTypeId) => $query->where('pass_type_id', $passTypeId))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status));

        $statusCounts = $passesForMonth()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $activeCount = $passesForMonth()
            ->where('status', PassengerPass::STATUS_PAID)
            ->where('starts_at', '<=', $now)
            ->where('expires_at', '>', $now)
            ->count();
        $scheduledCount = $passesForMonth()
            ->where('status', PassengerPass::STATUS_PAID)
            ->where('starts_at', '>', $now)
            ->count();
        $expiredCount = $passesForMonth()
            ->where('status', PassengerPass::STATUS_PAID)
            ->where('expires_at', '<=', $now)
            ->count();
        $pendingCount = (int) $statusCounts->get(PassengerPass::STATUS_PENDING_PAYMENT, 0);
        $totalAmounts = $passesForMonth()
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();
        $passFilterOptions = PassType::query()
            ->where('code', '!=', 'CARD')
            ->orderBy('name')
            ->pluck('name', 'id');
        $statusOptions = $this->passStatusOptions();
        $selectedPassTypeId = $filters['pass_type_id'] ?? '';
        $selectedStatus = $filters['status'] ?? '';

        return $this->backpackIndex()->with(compact(
            'activeCount',
            'expiredCount',
            'month',
            'pendingCount',
            'scheduledCount',
            'passFilterOptions',
            'selectedPassTypeId',
            'selectedStatus',
            'statusOptions',
            'totalAmounts'
        ));
    }

    protected function setupShowOperation(): void
    {
        $this->setupListOperation();
    }

    protected function setupCreateOperation(): void
    {
        CRUD::setValidation(PassengerPassRequest::class);
        CRUD::field('person_id')->label('Passenger')->type('select_from_array')
            ->options($this->passengerOptions())->allows_null(true);
        CRUD::field('pass_type_id')->label('Travel pass')->type('select_from_array')
            ->options($this->passTypeOptions());
    }

    protected function setupUpdateOperation(): void
    {
        $this->setupCreateOperation();
        CRUD::field('status')->label('Payment status')->type('select_from_array')->options([
            PassengerPass::STATUS_PENDING_PAYMENT => 'Pending payment',
            PassengerPass::STATUS_PAYMENT_FAILED => 'Payment failed',
            PassengerPass::STATUS_PAID => 'Paid',
        ]);
    }

    public function store(PassengerPassService $passService)
    {
        $this->crud->hasAccessOrFail('create');
        $request = $this->crud->validateRequest();
        $passService->createPass(
            (int) $request->input('person_id'),
            (int) $request->input('pass_type_id')
        );

        Alert::success('Passenger pass created and is awaiting payment.')->flash();

        return redirect(backpack_url('passenger-pass'));
    }

    public function update(PassengerPassService $passService)
    {
        $this->crud->hasAccessOrFail('update');
        $request = $this->crud->validateRequest();
        $passService->updatePendingPass(
            (int) $this->crud->getCurrentEntryId(),
            (int) $request->input('person_id'),
            (int) $request->input('pass_type_id'),
            (string) $request->input('status')
        );

        Alert::success(
            $request->input('status') === PassengerPass::STATUS_PAID
                ? 'Payment manually confirmed and pass activated.'
                : 'Passenger pass updated.'
        )->flash();

        return redirect(backpack_url('passenger-pass'));
    }

    public function destroy($id, PassengerPassService $passService)
    {
        $this->crud->hasAccessOrFail('delete');
        $passService->deletePendingPass((int) $id);

        Alert::success('Pending passenger pass deleted.')->flash();

        return redirect(backpack_url('passenger-pass'));
    }

    private function passengerOptions(): array
    {
        return Person::query()
            ->where('account_status', Person::STATUS_APPROVED)
            ->whereHas('bemRoles', fn ($query) => $query->where('code', 'PSG'))
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->mapWithKeys(fn ($person) => [$person->id => $person->full_name])
            ->all();
    }

    private function passTypeOptions(): array
    {
        return PassType::query()
            ->where('is_active', true)
            ->where('code', '!=', 'CARD')
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn ($passType) => [
                $passType->id => $passType->name . ' — ' . $passType->coverage_label,
            ])
            ->all();
    }

    private function passStatusOptions(): array
    {
        return [
            PassengerPass::STATUS_PENDING_PAYMENT => 'Pending payment',
            PassengerPass::STATUS_PAID => 'Paid',
            PassengerPass::STATUS_PAYMENT_FAILED => 'Payment failed',
            PassengerPass::STATUS_CANCELLED => 'Cancelled',
            PassengerPass::STATUS_SUSPENDED => 'Suspended',
            PassengerPass::STATUS_REFUNDED => 'Refunded',
        ];
    }

}
