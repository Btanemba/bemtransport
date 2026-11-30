<?php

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
