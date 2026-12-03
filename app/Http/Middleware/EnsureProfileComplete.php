<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureProfileComplete
{
    /**
     * Redirect users with an incomplete person profile to the My Profile
     * page, so they fill out the required details after registering.
     *
     * Phone is used as the "completed" sentinel because it is required
     * (and unique) when saving the profile form.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $person = backpack_user()?->person;

        if (
            $person
            && blank($person->phone)
            && ! $request->ajax()
            && ! $request->routeIs(
                'person.my-profile',
                'person.edit',
                'person.update',
                'backpack.auth.logout',
                'verification.*',
            )
        ) {
            return redirect()->route('person.my-profile');
        }

        return $next($request);
    }
}
