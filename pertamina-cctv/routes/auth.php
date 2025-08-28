<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use App\Livewire\Auth\ConfirmPassword as ConfirmPasswordComponent;
use App\Livewire\Auth\ForgotPassword as ForgotPasswordComponent;
use App\Livewire\Auth\Login as LoginComponent;
use App\Livewire\Auth\Register as RegisterComponent;
use App\Livewire\Auth\ResetPassword as ResetPasswordComponent;
use App\Livewire\Auth\VerifyEmail as VerifyEmailComponent;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', RegisterComponent::class)
        ->name('register');

    Route::get('login', LoginComponent::class)
        ->name('login');

    Route::get('forgot-password', ForgotPasswordComponent::class)
        ->name('password.request');

    Route::get('reset-password', ResetPasswordComponent::class)
        ->name('password.reset');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', VerifyEmailComponent::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::get('confirm-password', ConfirmPasswordComponent::class)
        ->name('password.confirm');
});
