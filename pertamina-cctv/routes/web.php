<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::post('/admin/start-streams', function () {
    Artisan::call('cctv:stream');
    return back()->with('status', 'Streams started');
})->middleware('auth');

require __DIR__.'/auth.php';
