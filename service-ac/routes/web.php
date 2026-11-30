<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderVerificationController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\AnnouncementController as CustomerAnnouncementController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/registration/status', [RegisterController::class, 'status'])->name('registration.status');
});

/*
 * Customer routes
 */
Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer', 'customer.approved'])
    ->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

        Route::resource('orders', OrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('/orders/{order}/payment', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/orders/{order}/payment', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');

        Route::get('/announcements', [CustomerAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/{announcement}', [CustomerAnnouncementController::class, 'show'])->name('announcements.show');
    });

/*
 * Admin routes
 */
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/users', [UserVerificationController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [UserVerificationController::class, 'show'])->name('users.show');
        Route::post('/users/{user}/approve', [UserVerificationController::class, 'approve'])->name('users.approve');
        Route::post('/users/{user}/reject', [UserVerificationController::class, 'reject'])->name('users.reject');

        Route::get('/orders', [OrderVerificationController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderVerificationController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/approve', [OrderVerificationController::class, 'approve'])->name('orders.approve');
        Route::post('/orders/{order}/reject', [OrderVerificationController::class, 'reject'])->name('orders.reject');
        Route::post('/orders/{order}/status', [OrderVerificationController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [PaymentVerificationController::class, 'show'])->name('payments.show');
        Route::post('/payments/{payment}/approve', [PaymentVerificationController::class, 'approve'])->name('payments.approve');
        Route::post('/payments/{payment}/reject', [PaymentVerificationController::class, 'reject'])->name('payments.reject');

        Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
    });
