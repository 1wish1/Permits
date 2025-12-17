<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PermitTypeController;

Route::middleware(['auth'])->group(function () {

    // User profile
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('user.profile.update');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Resident routes
    Route::middleware(['role:resident'])->group(function () {
        Route::resource('permits', PermitController::class);
    });

    // Admin routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/permit/permit', [PermitController::class, 'permit'])->name('permit.permit');
        Route::patch('/permits/{permit}/status', [PermitController::class, 'changeStatus'])->name('permits.changeStatus');

        // Resource routes for permit types (admin only)
        Route::resource('permit-types', PermitTypeController::class);
    });
});

Route::get('/', function () {
    return view('welcome'); 
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
