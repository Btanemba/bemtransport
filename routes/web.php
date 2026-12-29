<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\BackpackLoginController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\JobApplicationController;
use App\Models\JobPosting;
use App\Models\PassType;
use App\Models\TransportRoute;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::get('/services', function () {
	return view('pages.services', [
		'transportRoutes' => TransportRoute::where('status', 'active')
			->with(['routeStops.stop', 'departures'])->orderBy('name')->get(),
	]);
})->name('services');
Route::get('/fees', function () {
	return view('pages.fees', [
		'passTypes' => PassType::where('is_active', true)->where('code', '!=', 'CARD')
			->orderBy('duration_hours')->orderBy('name')->get(),
		'cardFee' => PassType::where('is_active', true)->where('code', 'CARD')->first(),
	]);
})->name('fees');
Route::get('/jobs', function () {
	return view('pages.jobs', [
		'jobPostings' => JobPosting::open()
			->orderByRaw('closes_at is null, closes_at')->orderBy('title')->get(),
	]);
})->name('jobs');
Route::post('/jobs/{jobPosting}/apply', [JobApplicationController::class, 'store'])
	->middleware('throttle:10,1')->name('jobs.apply');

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
