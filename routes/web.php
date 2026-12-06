<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest.monitoring', 'prevent.back'])->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth.monitoring')
    ->name('logout');

Route::middleware(['auth.monitoring', 'prevent.back'])->group(function (): void {
    Route::view('/', 'dashboard.index')->name('dashboard');
    Route::view('/riwayat-monitoring', 'dashboard.riwayat')->name('monitoring.riwayat');
    Route::view('/pengaturan', 'dashboard.pengaturan')->name('pengaturan');
});
