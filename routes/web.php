<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\BackpackLoginController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Models\PassType;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::get('/fees', function () {
	return view('pages.fees', [
		'passTypes' => PassType::where('is_active', true)->orderBy('duration_hours')->orderBy('name')->get(),
	]);
})->name('fees');

// Override Backpack's registration routes with our own controller, which
// also creates a Person with the default PSG role and links it to the User.
// These are registered after Backpack's routes, so they take precedence.
Route::group([
	'prefix' => config('backpack.base.route_prefix', 'admin'),
	'middleware' => config('backpack.base.web_middleware', 'web'),
], function () {
	Route::get('logout', [BackpackLoginController::class, 'logout'])->name('backpack.auth.logout');
	Route::post('logout', [BackpackLoginController::class, 'logout']);

	Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('backpack.auth.register');
	Route::post('register', [RegisterController::class, 'register']);

	// Override Backpack's email verification route so the signed link works
	// from any browser/device, not just the one the user registered on.
	Route::get('email/verify/{id}/{hash}', [VerifyEmailController::class, 'verifyEmail'])->name('verification.verify');
});
