<?php

use Illuminate\Support\Facades\Route;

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
});

// User group
Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::view('/dashboard', 'livewire.User.Dashboard')->name('dashboard');
});

require __DIR__.'/auth.php';
