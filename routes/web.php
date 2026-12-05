<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard.index')->name('dashboard');
Route::view('/riwayat-monitoring', 'dashboard.riwayat')->name('monitoring.riwayat');
Route::view('/pengaturan', 'dashboard.pengaturan')->name('pengaturan');
