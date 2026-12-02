<?php

use App\Http\Controllers\Admin\PersonCrudController;
use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\CRUD.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix' => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace' => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::get('my-profile', [PersonCrudController::class, 'myProfile'])->name('person.my-profile');
    Route::post('person/{person}/password-invitation', [PersonCrudController::class, 'sendPasswordInvitation'])
        ->name('person.password-invitation');
    Route::crud('person', 'PersonCrudController');
    Route::crud('bem-role', 'BemRoleCrudController');
    Route::crud('pass-type', 'PassTypeCrudController');
    Route::crud('rfid-card', 'RfidCardCrudController');
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */
