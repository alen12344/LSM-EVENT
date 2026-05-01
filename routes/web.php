<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;

Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/verify/{regNumber}', [EventController::class, 'verify'])->name('verify');
Route::get('/verify/{regNumber}/certificate', [EventController::class, 'downloadCertificatePublic'])->name('verify.certificate');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [EventController::class, 'dashboard'])->name('dashboard');
    Route::post('/events/{event}/register', [EventController::class, 'registerForEvent'])->name('events.register');
    Route::get('/registrations/{registration}/certificate', [EventController::class, 'downloadCertificate'])->name('registrations.certificate');
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    Route::resource('events', AdminController::class)->except(['show']);
    Route::get('registrations', [AdminController::class, 'registrations'])->name('registrations.index');
    Route::post('registrations/{registration}/certificate', [AdminController::class, 'uploadCertificate'])->name('registrations.certificate.upload');
    
    Route::get('social-links', [AdminController::class, 'socialLinksIndex'])->name('social-links.index');
    Route::get('social-links/create', [AdminController::class, 'socialLinksCreate'])->name('social-links.create');
    Route::post('social-links', [AdminController::class, 'socialLinksStore'])->name('social-links.store');
    Route::get('social-links/{social_link}/edit', [AdminController::class, 'socialLinksEdit'])->name('social-links.edit');
    Route::put('social-links/{social_link}', [AdminController::class, 'socialLinksUpdate'])->name('social-links.update');
    Route::delete('social-links/{social_link}', [AdminController::class, 'socialLinksDestroy'])->name('social-links.destroy');
});

// Midtrans Webhook
Route::post('/midtrans/webhook', [PaymentController::class, 'webhook'])->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
