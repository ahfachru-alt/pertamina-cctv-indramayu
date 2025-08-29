<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\ExportController;

Route::middleware(['web'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {
        // Authentication Routes for Admin
        Route::middleware('guest:admin')->group(function () {
            Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
            Route::post('/login', [AdminLoginController::class, 'store']);
        });

        // Protected Admin Routes
        Route::middleware('auth:admin')->group(function () {
            Route::view('/dashboard', 'livewire.Admin.dashboard')->name('dashboard');
            Route::get('/export/cctvs', [ExportController::class, 'cctvs'])->name('export.cctvs');
            Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
        });
    });

