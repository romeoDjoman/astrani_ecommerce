<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;

Route::get('/pages/{slug}', [PageController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendResetLink']);
Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset']);

Route::get('/auth/google/redirect', [\App\Http\Controllers\SocialAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [\App\Http\Controllers\SocialAuthController::class, 'handleGoogleCallback']);

Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\VerificationController::class, 'verify'])->name('verification.verify');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    
    // Email Verification Resend
    Route::post('/email/verification-notification', [\App\Http\Controllers\VerificationController::class, 'resend']);

    // Profile Management
    Route::put('/user/profile', [\App\Http\Controllers\UserController::class, 'updateProfile']);
    Route::put('/user/password', [\App\Http\Controllers\UserController::class, 'updatePassword']);
    Route::put('/user/addresses', [\App\Http\Controllers\UserController::class, 'updateAddresses']);
    // Orders Management
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'show']);
    Route::get('/orders/{id}/invoice', [\App\Http\Controllers\OrderController::class, 'invoice']);
    
    Route::post('/checkout', [CheckoutController::class, 'createSession']);
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

Route::post('/webhooks/stripe', [CheckoutController::class, 'webhook']);
