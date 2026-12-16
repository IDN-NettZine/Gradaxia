<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Auth\GoogleController;

// Google Authentication
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Pengguna belum login
Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

// Pengguna sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // Dashboard
    Route::get('/account', function () {
        return view('account.dashboard');
    })->name('account.dashboard');

    // Profil
    Route::get('/account/profile', [ProfileController::class, 'edit'])
        ->name('account.profile.edit');

    Route::put('/account/profile', [ProfileController::class, 'update'])
        ->name('account.profile.update');
});
