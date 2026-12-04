<?php

namespace App\Http\Middleware;

use App\Models\Person;
use Closure;
use Illuminate\Http\Request;

class EnsureAccountApproved
{
    /**
     * Keep passengers whose account has not been approved yet on the
     * account status page while still allowing an incomplete profile to
     * be completed.
     *
     * Only people with the PSG (Passenger) role are gated — staff and
     * administrator accounts are never locked out. While the status is
     * "More Information Needed" the profile pages stay reachable so the
     * passenger can correct their details.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $person = backpack_user()?->person;

        if (
            ! $person
            || $person->isApproved()
            || backpack_user()->hasAdministratorRole()
            || ! $person->isPassenger()
        ) {
            return $next($request);
        }

        $allowedRoutes = [
            'account.status',
            'backpack.auth.logout',
            'verification.*',
        ];

        if (blank($person->phone) || $person->account_status === Person::STATUS_MORE_INFO) {
            $allowedRoutes = array_merge($allowedRoutes, [
                'person.my-profile',
                'person.edit',
                'person.update',
            ]);
        }

        if (! $request->routeIs(...$allowedRoutes)) {
            if (! $request->isMethod('GET') || $request->expectsJson() || $request->ajax()) {
                abort(403, 'Your account must be approved before you can access this service.');
            }

            return redirect()->route('account.status');
        }

        return $next($request);
    }
}
