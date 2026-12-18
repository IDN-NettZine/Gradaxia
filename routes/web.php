<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleController;

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\StudentVerificationController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VerificationController;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Account\NotificationController;

// ==========================================
// GOOGLE AUTHENTICATION
// ==========================================

Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ==========================================
// GUEST ROUTES
// ==========================================

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

// ==========================================
// AUTHENTICATED USER ROUTES
// ==========================================

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard Mahasiswa
    Route::get('/account', function () {
        $verification = auth()->user()->studentVerification;

        return view('account.dashboard', compact('verification'));
    })->name('account.dashboard');

    // Profil Mahasiswa
    Route::get('/account/profile', [ProfileController::class, 'edit'])->name('account.profile.edit');

    Route::put('/account/profile', [ProfileController::class, 'update'])->name('account.profile.update');

    // Verifikasi Mahasiswa
    Route::get('/account/verification', [StudentVerificationController::class, 'index'])->name('account.verification');

    Route::post('/account/verification', [StudentVerificationController::class, 'store'])->name('account.verification.store');

    Route::post('/account/verification/otp', [StudentVerificationController::class, 'verifyOtp'])->name('account.verification.otp');

    Route::post('/account/verification/otp/resend', [StudentVerificationController::class, 'resendOtp'])->name('account.verification.otp.resend');

    // Notifikasi Mahasiswa
    Route::get('/account/notifications', [NotificationController::class, 'index'])->name('account.notifications.index');

    Route::post('/account/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('account.notifications.read');

    Route::post('/account/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('account.notifications.read-all');
});

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Manajemen Verifikasi Mahasiswa
        Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');

        // Detail Verifikasi Mahasiswa
        Route::get('/verifications/{verification}', [VerificationController::class, 'show'])->name('verifications.show');

        // Preview Dokumen KTM
        Route::get('/verifications/{verification}/ktm', [VerificationController::class, 'showKtm'])->name('verifications.ktm');

        // Aksi Verifikasi KTM
        Route::post('/verifications/{verification}/approve', [VerificationController::class, 'approve'])->name('verifications.approve');

        Route::post('/verifications/{verification}/reject', [VerificationController::class, 'reject'])->name('verifications.reject');
    });
