<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// API endpoints for SPA data
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);
    Route::get('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'show']);
    Route::put('/profile', [\App\Http\Controllers\Api\ProfileController::class, 'update']);
    
    // Payment routes
    Route::post('/payment/initiate', [\App\Http\Controllers\Api\PaymentController::class, 'initiate']);
    Route::get('/payment/verify/{reference}', [\App\Http\Controllers\Api\PaymentController::class, 'verify']);
    Route::get('/payment/history', [\App\Http\Controllers\Api\PaymentController::class, 'history']);
    Route::get('/payment/status', [\App\Http\Controllers\Api\PaymentController::class, 'checkPaymentStatus']);
});

// Payment callback (no auth required for Paystack callback)
Route::get('/api/payment/callback', [\App\Http\Controllers\Api\PaymentController::class, 'callback'])->name('api.payment.callback');

Route::middleware(['auth', 'admin'])->prefix('api/admin')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Api\AdminController::class, 'index']);
    Route::get('/members', [\App\Http\Controllers\Api\AdminController::class, 'members']);
    Route::get('/members/{id}', [\App\Http\Controllers\Api\AdminController::class, 'member']);
    Route::put('/members/{id}', [\App\Http\Controllers\Api\AdminController::class, 'updateMember']);
    Route::post('/members/{id}/approve', [\App\Http\Controllers\Api\AdminController::class, 'approveMember']);
    Route::post('/members/{id}/renew', [\App\Http\Controllers\Api\AdminController::class, 'renewMembership']);
    Route::get('/badges', [\App\Http\Controllers\Api\AdminController::class, 'badges']);
    Route::get('/certificates', [\App\Http\Controllers\Api\AdminController::class, 'certificates']);
    Route::get('/members/{id}/badges', [\App\Http\Controllers\Api\AdminController::class, 'memberBadges']);
    Route::get('/members/{id}/certificates', [\App\Http\Controllers\Api\AdminController::class, 'memberCertificates']);
});

// Profile routes (if using Breeze)
Route::middleware('auth')->group(function () {
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes (legacy server actions remain available for API and downloads)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Badge download routes
    Route::get('/badges/download/png/{badgeId}', [BadgeController::class, 'downloadPNG'])->name('badges.download.png');
    Route::get('/badges/download/pdf/{badgeId}', [BadgeController::class, 'downloadPDF'])->name('badges.download.pdf');

    // PDF download and preview routes (admin side)
    Route::get('/certificates/{id}/download', [AdminController::class, 'downloadCertificate'])->name('admin.certificates.download');
    Route::get('/badges/{id}/download', [AdminController::class, 'downloadBadge'])->name('admin.badges.download');
    Route::get('/certificates/{id}/preview', [AdminController::class, 'previewCertificate'])->name('admin.certificates.preview');
    Route::get('/badges/{id}/preview', [AdminController::class, 'previewBadge'])->name('admin.badges.preview');
});

// Certificate download and preview routes for members (user-facing)
Route::middleware(['auth'])->prefix('member')->group(function () {
    Route::get('/certificates/download/{id}', [AdminController::class, 'downloadMemberCertificate'])->name('member.certificates.download');
    Route::get('/certificates/preview/{id}', [AdminController::class, 'previewMemberCertificate'])->name('member.certificates.preview');
});

// Auth routes
require __DIR__.'/auth.php';

// Public badge verification route
Route::get('/verify/{badgeId}', [BadgeController::class, 'verify'])->name('badges.verify');

// SPA Fallback - Serve the React SPA for all other routes
// This must be last to catch everything
Route::view('/{any}', 'spa')->where('any', '.*')->name('spa');
