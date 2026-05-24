<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\SeriMotorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Resource CRUD untuk Motor (Eloquent ORM)
    Route::resource('motors', MotorController::class);

    // Resource CRUD untuk Seri Motor + relasi (Eloquent ORM)
    Route::resource('seri', SeriMotorController::class);
});

require __DIR__.'/auth.php';
