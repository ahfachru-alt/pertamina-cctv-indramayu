<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MapDataController;

Route::view('/', 'welcome');

// User dashboard
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'role:user|admin'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

// Admin group
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'livewire.Admin.Dashboard')->name('dashboard');
    Route::get('/exports/users', [ExportController::class, 'users'])->name('exports.users');
    Route::get('/exports/buildings', [ExportController::class, 'buildings'])->name('exports.buildings');
    Route::get('/exports/rooms', [ExportController::class, 'rooms'])->name('exports.rooms');
    Route::get('/exports/cctvs', [ExportController::class, 'cctvs'])->name('exports.cctvs');
});

// User group
Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::view('/dashboard', 'livewire.User.Dashboard')->name('dashboard');
    Route::get('/maps', \App\Livewire\User\Maps::class)->name('maps');
});

// Map data APIs
Route::middleware(['auth', 'verified'])->prefix('api/map')->group(function () {
    Route::get('/buildings', [MapDataController::class, 'buildings']);
    Route::get('/buildings/{building}/cctvs', [MapDataController::class, 'buildingCctvs']);
});

require __DIR__.'/auth.php';
