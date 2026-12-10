<?php

use App\Http\Controllers\Admin\PersonCrudController;
use App\Http\Controllers\Admin\CardRequestCrudController;
use App\Http\Controllers\AccountStatusController;
use App\Http\Controllers\BusCardController;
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
    Route::get('account-status', [AccountStatusController::class, 'index'])->name('account.status');
    Route::get('bus-card', [BusCardController::class, 'index'])->name('bus-card.index');
    Route::post('bus-card', [BusCardController::class, 'store'])->name('bus-card.store');
    Route::post('bus-card/report', [BusCardController::class, 'report'])->name('bus-card.report');
    Route::get('card-request/{id}/allocate', [CardRequestCrudController::class, 'allocate'])->name('card-request.allocate');
    Route::get('card-request/{id}/payment', [CardRequestCrudController::class, 'showPayment'])->name('card-request.payment');
    Route::post('card-request/{id}/payment', [CardRequestCrudController::class, 'recordPayment'])->name('card-request.payment.store');
    Route::post('card-request/{id}/reject', [CardRequestCrudController::class, 'reject'])->name('card-request.reject');
    Route::post('person/{person}/password-invitation', [PersonCrudController::class, 'sendPasswordInvitation'])
        ->name('person.password-invitation');
    Route::get('person/{person}/account-status', [PersonCrudController::class, 'reviewAccountStatus'])
        ->name('person.account-status.review');
    Route::get('person/{person}/identification-document', [PersonCrudController::class, 'reviewIdentificationDocument'])
        ->name('person.identification-document');
    Route::post('person/{person}/account-status', [PersonCrudController::class, 'updateAccountStatus'])
        ->name('person.account-status');
    Route::crud('person', 'PersonCrudController');
    Route::crud('bem-role', 'BemRoleCrudController');
    Route::crud('pass-type', 'PassTypeCrudController');
    Route::crud('passenger-pass', 'PassengerPassCrudController');
    Route::crud('rfid-card', 'RfidCardCrudController');
    Route::crud('card-request', 'CardRequestCrudController');
    Route::crud('vehicle', 'VehicleCrudController');
    Route::post('driver-assignment/random-assign', [\App\Http\Controllers\Admin\DriverAssignmentCrudController::class, 'randomAssign'])
        ->name('driver-assignment.random-assign');
    Route::crud('driver-assignment', 'DriverAssignmentCrudController');
    Route::crud('stop', 'StopCrudController');
    Route::crud('transport-route', 'TransportRouteCrudController');
    Route::crud('job-posting', 'JobPostingCrudController');
    Route::get('job-application/{id}/cv', [\App\Http\Controllers\Admin\JobApplicationCrudController::class, 'downloadCv'])
        ->name('job-application.cv');
    Route::crud('job-application', 'JobApplicationCrudController');
}); // this should be the absolute last line of this file

/**
 * DO NOT ADD ANYTHING HERE.
 */
