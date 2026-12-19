<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// AUTH CONTROLLERS
// ==========================================

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleController;

// ==========================================
// ACCOUNT CONTROLLERS
// ==========================================

use App\Http\Controllers\Account\ProfileController;
use App\Http\Controllers\Account\StudentVerificationController;
use App\Http\Controllers\Account\NotificationController;
use App\Http\Controllers\Account\StoreController;
use App\Http\Controllers\Account\ProductController;
use App\Http\Controllers\Account\CartController;
use App\Http\Controllers\Account\CheckoutController;
use App\Http\Controllers\Account\OrderController;
use App\Http\Controllers\Account\ChatController;
use App\Http\Controllers\Account\ReviewController;
use App\Http\Controllers\Account\ReportController;
use App\Http\Controllers\Account\FavoriteController;

// ==========================================
// ADMIN CONTROLLERS
// ==========================================

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\ReviewModerationController;

// ==========================================
// MARKETPLACE CONTROLLER
// ==========================================

use App\Http\Controllers\MarketplaceController;

// ==========================================
// GOOGLE AUTHENTICATION
// ==========================================

Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

// ==========================================
// HALAMAN UTAMA — LANGSUNG KE MARKETPLACE
// ==========================================

Route::get('/', [MarketplaceController::class, 'index'])
    ->name('home');

// ==========================================
// MARKETPLACE - PUBLIC
// ==========================================

Route::get('/marketplace', [MarketplaceController::class, 'index'])
    ->name('marketplace.index');

Route::get('/marketplace/{product:slug}', [MarketplaceController::class, 'show'])
    ->name('marketplace.show');

// ==========================================
// GUEST ROUTES
// ==========================================

Route::middleware('guest')->group(function () {

    // Register
    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->name('login.store');
});

// ==========================================
// AUTHENTICATED USER ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    // ======================================
    // DASHBOARD MAHASISWA
    // ======================================

    Route::get('/account', function () {
        $verification = auth()->user()->studentVerification;

        return view('account.dashboard', compact('verification'));
    })->name('account.dashboard');

    // ======================================
    // PROFIL MAHASISWA
    // ======================================

    Route::get('/account/profile', [ProfileController::class, 'edit'])
        ->name('account.profile.edit');

    Route::put('/account/profile', [ProfileController::class, 'update'])
        ->name('account.profile.update');

    // ======================================
    // VERIFIKASI MAHASISWA
    // ======================================

    Route::get('/account/verification', [StudentVerificationController::class, 'index'])
        ->name('account.verification');

    Route::post('/account/verification', [StudentVerificationController::class, 'store'])
        ->name('account.verification.store');

    Route::post('/account/verification/otp', [StudentVerificationController::class, 'verifyOtp'])
        ->name('account.verification.otp');

    Route::post('/account/verification/otp/resend', [StudentVerificationController::class, 'resendOtp'])
        ->name('account.verification.otp.resend');

    // ======================================
    // NOTIFIKASI MAHASISWA
    // ======================================

    Route::get('/account/notifications', [NotificationController::class, 'index'])
        ->name('account.notifications.index');

    Route::get('/account/notifications/poll', [NotificationController::class, 'poll'])
        ->name('account.notifications.poll');

    Route::post('/account/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('account.notifications.read');

    Route::post('/account/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('account.notifications.read-all');

    // ======================================
    // TOKO MAHASISWA
    // ======================================

    Route::get('/account/store/create', [StoreController::class, 'create'])
        ->name('account.store.create');

    Route::post('/account/store', [StoreController::class, 'store'])
        ->name('account.store.store');

    Route::get('/account/store', [StoreController::class, 'show'])
        ->name('account.store.show');

    Route::get('/account/store/edit', [StoreController::class, 'edit'])
        ->name('account.store.edit');

    Route::put('/account/store', [StoreController::class, 'update'])
        ->name('account.store.update');

    // ======================================
    // WISHLIST / FAVORIT
    // ======================================

    Route::get('/account/wishlist', [FavoriteController::class, 'index'])
        ->name('account.wishlist.index');

    Route::post('/account/wishlist/{product}', [FavoriteController::class, 'toggle'])
        ->name('account.wishlist.toggle');

    // ======================================
    // MANAJEMEN PRODUK MAHASISWA
    // ======================================

    Route::get('/account/products', [ProductController::class, 'index'])
        ->name('account.products.index');

    Route::get('/account/products/create', [ProductController::class, 'create'])
        ->name('account.products.create');

    Route::post('/account/products', [ProductController::class, 'store'])
        ->name('account.products.store');

    Route::get('/account/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('account.products.edit');

    Route::put('/account/products/{product}', [ProductController::class, 'update'])
        ->name('account.products.update');

    Route::patch('/account/products/{product}/archive', [ProductController::class, 'archive'])
        ->name('account.products.archive');

    Route::patch('/account/products/{product}/stock', [ProductController::class, 'adjustStock'])
        ->name('account.products.stock');

    // ======================================
    // KERANJANG
    // ======================================

    Route::get('/account/cart', [CartController::class, 'index'])
        ->name('account.cart.index');

    Route::post('/account/cart/{product}', [CartController::class, 'store'])
        ->name('account.cart.store');

    Route::patch('/account/cart/items/{cartItem}', [CartController::class, 'update'])
        ->name('account.cart.update');

    Route::delete('/account/cart/items/{cartItem}', [CartController::class, 'destroy'])
        ->name('account.cart.destroy');

    // ======================================
    // CHECKOUT
    // ======================================

    Route::get('/account/checkout', [CheckoutController::class, 'index'])
        ->name('account.checkout.index');

    Route::post('/account/checkout', [CheckoutController::class, 'store'])
        ->name('account.checkout.store');

    Route::get('/account/checkout/success', [CheckoutController::class, 'success'])
        ->name('account.checkout.success');

    // ======================================
    // PENGELOLAAN PESANAN
    // ======================================

    Route::prefix('account/orders')
        ->name('account.orders.')
        ->group(function () {

            Route::get('/', [OrderController::class, 'index'])
                ->name('index');

            Route::get('/incoming', [OrderController::class, 'incoming'])
                ->name('incoming');

            Route::get('/{order}', [OrderController::class, 'show'])
                ->name('show');

            Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('status');

            Route::patch('/{order}/cancel', [OrderController::class, 'cancel'])
                ->name('cancel');
        });

    // ======================================
    // CHAT / PESAN
    // ======================================

    Route::prefix('account/chat')
        ->name('account.chat.')
        ->group(function () {

            Route::get('/', [ChatController::class, 'index'])
                ->name('index');

            Route::post('/product/{product}/start', [ChatController::class, 'start'])
                ->name('start');

            Route::get('/{conversation}', [ChatController::class, 'show'])
                ->name('show');

            Route::post('/{conversation}/messages', [ChatController::class, 'send'])
                ->name('send');

            Route::get('/{conversation}/messages', [ChatController::class, 'fetch'])
                ->name('fetch');
        });

    // ======================================
    // ULASAN PRODUK DAN TOKO
    // ======================================

    Route::prefix('account/reviews')
        ->name('account.reviews.')
        ->group(function () {

            Route::post('/product/{orderItem}', [ReviewController::class, 'storeProduct'])
                ->name('product');

            Route::post('/store/{order}', [ReviewController::class, 'storeStore'])
                ->name('store');
        });

    // ======================================
    // PELAPORAN ULASAN
    // ======================================

    Route::prefix('account/reports')
        ->name('account.reports.')
        ->group(function () {

            Route::get('/', [ReportController::class, 'index'])
                ->name('index');

            Route::post('/product-review/{review}', [ReportController::class, 'storeProductReview'])
                ->name('product-review');

            Route::post('/store-review/{review}', [ReportController::class, 'storeStoreReview'])
                ->name('store-review');
        });
});

// ==========================================
// ADMIN ROUTES
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // VERIFIKASI MAHASISWA
        Route::get('/verifications', [VerificationController::class, 'index'])
            ->name('verifications.index');

        Route::get('/verifications/{verification}', [VerificationController::class, 'show'])
            ->name('verifications.show');

        Route::get('/verifications/{verification}/ktm', [VerificationController::class, 'showKtm'])
            ->name('verifications.ktm');

        Route::post('/verifications/{verification}/approve', [VerificationController::class, 'approve'])
            ->name('verifications.approve');

        Route::post('/verifications/{verification}/reject', [VerificationController::class, 'reject'])
            ->name('verifications.reject');

        // MODERASI PRODUK
        Route::get('/products', [AdminProductController::class, 'index'])
            ->name('products.index');

        Route::get('/products/{product}', [AdminProductController::class, 'show'])
            ->name('products.show');

        Route::patch('/products/{product}/approve', [AdminProductController::class, 'approve'])
            ->name('products.approve');

        Route::patch('/products/{product}/reject', [AdminProductController::class, 'reject'])
            ->name('products.reject');

        // MODERASI LAPORAN
        Route::prefix('reports')
            ->name('reports.')
            ->group(function () {

            Route::get('/', [AdminReportController::class, 'index'])
                ->name('index');

            Route::get('/{report}', [AdminReportController::class, 'show'])
                ->name('show');

            Route::patch('/{report}/status', [AdminReportController::class, 'updateStatus'])
                ->name('status');
        });

        // MODERASI ULASAN
        Route::prefix('reviews')
            ->name('reviews.')
            ->group(function () {

            Route::patch('/product/{review}/hide', [
                ReviewModerationController::class,
                'hideProductReview'
            ])->name('product.hide');

            Route::patch('/product/{review}/unhide', [
                ReviewModerationController::class,
                'unhideProductReview'
            ])->name('product.unhide');

            Route::patch('/store/{review}/hide', [
                ReviewModerationController::class,
                'hideStoreReview'
            ])->name('store.hide');

            Route::patch('/store/{review}/unhide', [
                ReviewModerationController::class,
                'unhideStoreReview'
            ])->name('store.unhide');
        });
    });
