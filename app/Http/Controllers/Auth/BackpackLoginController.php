<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;

class BackpackLoginController extends \Backpack\CRUD\app\Http\Controllers\Auth\LoginController
{
    protected function loggedOut(Request $request)
    {
        return redirect()->route('home');
    }
}
