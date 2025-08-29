<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\MessageController;

Route::middleware(['web'])
    ->group(function () {
        // Default Breeze Auth already registered in auth.php for users
        Route::middleware(['auth', 'verified'])->group(function () {
            Route::view('/user/dashboard', 'livewire.User.dashboard')->name('user.dashboard');
            Route::view('/maps', 'livewire.User.maps.index')->name('user.maps');
            Route::get('/messages', [MessageController::class, 'index'])->name('user.messages');
            Route::post('/messages', [MessageController::class, 'store']);
        });
    });

