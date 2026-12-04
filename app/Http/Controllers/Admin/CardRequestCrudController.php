<?php

namespace App\Http\Controllers\Admin;

use App\Models\CardRequest;
use App\Models\CardPayment;
use App\Models\Person;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Prologue\Alerts\Facades\Alert;

class CardRequestCrudController extends BaseCrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation {
        index as protected backpackIndex;
    }

    private function selectedMonth(): Carbon
    {
        $data = request()->validate(['month' => ['nullable', 'date_format:Y-m']]);

        return isset($data['month'])
            ? Carbon::createFromFormat('Y-m', $data['month'])->startOfMonth()
            : now()->startOfMonth();
    }

    public function setup()
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        CRUD::setModel(CardRequest::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/card-request');
        CRUD::setEntityNameStrings('card request', 'card requests');
    }

    protected function setupListOperation()
    {
     
        $month = $this->selectedMonth();
        CRUD::setListView('admin.card-requests.list');
        CRUD::addBaseClause('where', 'card_requests.created_at', '>=', $month);
        CRUD::addBaseClause('where', 'card_requests.created_at', '<', $month->copy()->addMonth());
        CRUD::orderBy('created_at', 'desc');
        CRUD::column('last_name')->label('Last name')->type('select')->entity('person')->model(Person::class)->attribute('last_name');
        CRUD::column('first_name')->label('First name')->type('select')->entity('person')->model(Person::class)->attribute('first_name');
        CRUD::column('photo')->label('Photo')->type('view')->view('admin.card-requests.column')
            ->orderable(false)->searchLogic(false);
        CRUD::column('note')->label('Note')->type('textarea')->limit(1000);
        CRUD::column('created_at')->label('Requested')->type('datetime');
        CRUD::column('status')->type('view')->view('admin.card-requests.column');
        CRUD::column('payment_status')->label('Payment')->type('view')->view('admin.card-requests.column')
            ->orderable(false)->searchLogic(false);
        CRUD::column('fee')->label('Card fee')->type('text')
            ->value(fn ($entry) => $entry->fee_amount === null ? '-' : $entry->fee_currency . ' ' . $entry->fee_amount)
            ->orderable(false)->searchLogic(false);
        CRUD::column('rfidCard')->label('Card number')->type('select')->entity('rfidCard')
            ->model(\App\Models\RfidCard::class)->attribute('card_number');
        CRUD::column('processed_at')->label('Processed')->type('datetime');
        CRUD::with(['person', 'rfidCard', 'payment']);
        CRUD::addButton('line', 'record_card_payment', 'view', 'admin.buttons.record-card-payment');
        CRUD::addButton('line', 'allocate_card', 'view', 'admin.buttons.allocate-card');
        CRUD::addButton('line', 'reject_request', 'view', 'admin.buttons.reject-card-request');
        $this->crud->removeButton('preview');
        $this->crud->removeButton('update');
        $this->crud->removeButton('revisions');
        $this->crud->removeButton('delete');
        $this->crud->removeButton('show');
    }

    public function index()
    {
        $month = $this->selectedMonth();
        $end = $month->copy()->addMonth();
        $counts = CardRequest::where('created_at', '>=', $month)
            ->where('created_at', '<', $end)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $cashTotals = CardPayment::where('method', 'cash')
            ->where('status', 'confirmed')
            ->where('confirmed_at', '>=', $month)
            ->where('confirmed_at', '<', $end)
            ->selectRaw('currency, sum(amount) as total')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        return $this->backpackIndex()->with(compact('month', 'counts', 'cashTotals'));
    }

    public function allocate($id)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        $cardRequest = CardRequest::pending()->findOrFail($id);
        abort_if($cardRequest->person->rfidCards()->where('status', 'active')->exists(), 409, 'This passenger already has an active bus card.');
        abort_unless($cardRequest->isPaymentSatisfied(), 409, 'Payment must be confirmed before a card can be allocated.');

        return redirect(backpack_url('rfid-card/create') . '?' . http_build_query(['person_id' => $cardRequest->person_id]));
    }

    public function showPayment($id)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        $cardRequest = CardRequest::pending()->with(['person', 'payment'])->findOrFail($id);
        abort_if($cardRequest->payment_exempt || $cardRequest->payment, 409, 'This request does not need a cash payment.');
        abort_if($cardRequest->fee_amount === null || $cardRequest->fee_currency === null, 409, 'The card fee is missing from this request.');

        return view('admin.card-requests.payment', compact('cardRequest'));
    }

    public function recordPayment(Request $request, $id)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        $data = $request->validate(['reference' => ['nullable', 'string', 'max:100']]);
        $cardRequest = CardRequest::findOrFail($id);

        DB::transaction(function () use ($cardRequest, $data) {
            Person::whereKey($cardRequest->person_id)->lockForUpdate()->firstOrFail();
            $cardRequest = CardRequest::pending()->lockForUpdate()->findOrFail($cardRequest->getKey());
            if ($cardRequest->payment_exempt || $cardRequest->payment()->exists()) {
                throw ValidationException::withMessages(['reference' => 'This request does not need a cash payment.']);
            }
            if ($cardRequest->fee_amount === null || $cardRequest->fee_currency === null) {
                throw ValidationException::withMessages(['reference' => 'The card fee is missing from this request.']);
            }

            $cardRequest->payment()->create([
                'amount' => $cardRequest->fee_amount,
                'currency' => $cardRequest->fee_currency,
                'method' => 'cash',
                'status' => 'confirmed',
                'reference' => $data['reference'] ?? null,
                'confirmed_by' => backpack_user()->getAuthIdentifier(),
                'confirmed_at' => now(),
            ]);
        });

        Alert::success('Cash payment recorded. The card can now be allocated.')->flash();

        return redirect(backpack_url('card-request'));
    }

    public function reject($id)
    {
        abort_unless(backpack_user()?->hasAdministratorRole(), 403);
        $cardRequest = CardRequest::findOrFail($id);

        DB::transaction(function () use ($cardRequest) {
            Person::whereKey($cardRequest->person_id)->lockForUpdate()->firstOrFail();
            $cardRequest = CardRequest::pending()->lockForUpdate()->findOrFail($cardRequest->getKey());
            abort_if($cardRequest->payment()->exists(), 409, 'A request with a recorded payment cannot be rejected until a refund process is available.');
            $cardRequest->update([
                'status' => 'rejected',
                'processed_by' => backpack_user()->getAuthIdentifier(),
                'processed_at' => now(),
            ]);
        });

        Alert::success('Bus card request rejected.')->flash();

        return redirect(backpack_url('card-request'));
    }
}
