<?php

use App\Http\Controllers\Auth\CustomRegisterController;  // Updated
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // API endpoints for login/register
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::post('register', [CustomRegisterController::class, 'store']);
    
    // Password reset API endpoints
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');

    // SPA endpoints - serve spa.blade.php for all auth pages
    Route::view('login', 'spa')->name('login');
    Route::view('register', 'spa')->name('register');
    Route::view('forgot-password', 'spa')->name('password.request');
    Route::view('reset-password/{token}', 'spa')->name('password.reset');
});

Route::middleware('auth')->group(function () {
    // Password Management (keep Breeze defaults)
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
});