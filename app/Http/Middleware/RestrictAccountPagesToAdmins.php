<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictAccountPagesToAdmins
{
    /**
     * Backpack's My Account pages (edit-account-info, change-password)
     * are reserved for administrators. Regular users (e.g. PSG) manage
     * their details on the My Profile page instead.
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->routeIs('backpack.account.*') && ! backpack_user()?->hasAdministratorRole()) {
            abort(403);
        }

        return $next($request);
    }
}
