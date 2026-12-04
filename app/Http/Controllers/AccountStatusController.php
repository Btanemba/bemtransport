<?php

namespace App\Http\Controllers;

use Prologue\Alerts\Facades\Alert;

class AccountStatusController extends Controller
{
    /**
     * Account status page shown to passengers whose account has not been
     * approved yet (see EnsureAccountApproved middleware).
     */
    public function index()
    {
        $person = backpack_user()?->person;

        if (! $person) {
            Alert::warning('Your account is not linked to a person profile. Please contact an administrator.')->flash();

            return redirect()->route('backpack.dashboard');
        }

        if ($person->isApproved() || ! $person->isPassenger()) {
            return redirect()->route('backpack.dashboard');
        }

        return view('admin.account-status', ['person' => $person]);
    }
}
