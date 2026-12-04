<?php

namespace App\Http\Controllers;

use App\Models\CardReport;
use App\Models\PassType;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Prologue\Alerts\Facades\Alert;

class BusCardController extends Controller
{
    public function index()
    {
        $person = backpack_user()?->person;

        if (! $person) {
            Alert::warning('Your account is not linked to a person profile. Please contact an administrator.')->flash();

            return redirect()->route('backpack.dashboard');
        }

        return view('admin.bus-card.index', [
            'person' => $person,
            'activeCard' => $person->rfidCards()->where('status', 'active')->first(),
            'reportedCard' => $person->rfidCards()->whereIn('status', ['lost', 'stolen'])->latest('id')->first(),
            'requests' => $person->cardRequests()->with('payment')->latest('id')->paginate(10),
            'hasPendingRequest' => $person->cardRequests()->pending()->exists(),
            'cardFee' => PassType::where('code', 'CARD')->where('is_active', true)->where('price', '>', 0)->first(),
        ]);
    }

    public function store(Request $request)
    {
        $person = backpack_user()?->person;
        abort_unless($person, 403, 'Your account must be linked to a person profile to request a bus card.');
        abort_if($person->isPassenger() && ! $person->isApproved(), 403, 'Your account must be approved before you can request a bus card.');
        $data = $request->validate(['note' => ['nullable', 'string', 'max:1000']]);

        DB::transaction(function () use ($person, $data) {
            $person = Person::whereKey($person->getKey())->lockForUpdate()->firstOrFail();

            if ($person->rfidCards()->where('status', 'active')->exists()) {
                throw ValidationException::withMessages(['note' => 'You already have an active bus card.']);
            }

            if ($person->cardRequests()->pending()->exists()) {
                throw ValidationException::withMessages(['note' => 'You already have a pending bus card request.']);
            }

            $fee = PassType::where('code', 'CARD')->where('is_active', true)
                ->where('price', '>', 0)->lockForUpdate()->first();
            if (! $fee) {
                throw ValidationException::withMessages(['note' => 'The card fee is unavailable. Please contact an administrator.']);
            }

            $person->cardRequests()->create([
                'note' => $data['note'] ?? null,
                'fee_amount' => $fee->price,
                'fee_currency' => $fee->currency,
            ]);
        });

        Alert::success('Your bus card request has been submitted. An administrator will review it.')->flash();

        return redirect()->route('bus-card.index');
    }

    public function report(Request $request)
    {
        $person = backpack_user()?->person;
        abort_unless($person, 403, 'Your account must be linked to a person profile to report a bus card.');
        abort_if($person->isPassenger() && ! $person->isApproved(), 403, 'Your account must be approved before you can report a bus card.');
        $data = $request->validate([
            'reason' => ['required', Rule::in(array_keys(CardReport::REASONS))],
            'report_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($person, $data) {
            $card = $person->rfidCards()->where('status', 'active')->lockForUpdate()->first();

            if (! $card) {
                throw ValidationException::withMessages(['reason' => 'You do not have an active bus card to report.']);
            }

            $person->cardReports()->create([
                'rfid_card_id' => $card->id,
                'reason' => $data['reason'],
                'note' => $data['report_note'] ?? null,
            ]);

            $card->update([
                'status' => CardReport::REASON_STATUSES[$data['reason']],
                'blocked_at' => now(),
            ]);
        });

        Alert::success('Your bus card has been reported as ' . strtolower(CardReport::REASONS[$data['reason']]) . ' and deactivated. You can request a replacement card below.')->flash();

        return redirect()->route('bus-card.index');
    }
}
