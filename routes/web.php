<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Landing + Static
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::view('/about', 'static.about')->name('about');

// Resources (CRUD)
Route::resource('instructors', InstructorController::class);
Route::resource('workshops', WorkshopController::class);
Route::resource('registrations', RegistrationController::class);
