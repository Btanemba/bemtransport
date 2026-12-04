<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Backpack\CRUD\app\Http\Controllers\Auth\VerifyEmailController as BackpackVerifyEmailController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class VerifyEmailController extends BackpackVerifyEmailController
{
    /**
     * Verify the user identified by the signed URL.
     *
     * Unlike Backpack's default implementation, this does not rely on the
     * session or the `backpack_email_verification` cookie from the device
     * the user registered on, so the link works from any browser/device.
     * Authenticity is guaranteed by the `signed` middleware (applied in
     * the parent constructor) plus the email hash check below.
     */
    public function verifyEmail(Request $request)
    {
        $user = User::findOrFail($request->route('id'));

        if (! hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
            throw new AuthorizationException();
        }

        if (! $user->hasVerifiedEmail() && $user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        // Already logged in as this user (e.g. opened on the same device)?
        // Go straight to the dashboard.
        if (backpack_auth()->check() && backpack_user()->is($user)) {
            return redirect($this->redirectTo);
        }

        return redirect()->route('backpack.auth.login')
            ->with('status', 'Your email address has been verified. Please log in to continue.');
    }
}
