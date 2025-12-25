<?php

use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Middleware\EnsureUserIsAdminOrBarber;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\SettingsController;

Route::middleware(['auth', 'verified', EnsureUserIsAdminOrBarber::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

