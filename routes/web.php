<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/login');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['ceklogin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('tasks', TaskController::class);

    Route::middleware(['cekrole:produksi'])->group(function () {
    });

    Route::middleware(['cekrole:pimpinan'])->group(function () {
        Route::get('/monitoring', [TaskController::class, 'monitoring']);
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::resource('users', UserController::class);
    });

    Route::get('/laporan/export', [LaporanController::class, 'exportPdf'])->name('laporan.export');

});
