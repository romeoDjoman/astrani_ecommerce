<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\Api\HeroSettingsController;
use App\Http\Controllers\Api\MarqueeSettingsController;
use App\Http\Controllers\Api\PromoSettingsController;
use App\Http\Controllers\Api\ReassuranceSettingsController;
use App\Http\Controllers\Api\FooterSettingsController;
use App\Http\Controllers\Api\ContactSettingsController;

Route::get('/pages/{slug}', [PageController::class, 'show']);

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendResetLink']);
    Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset']);
});

Route::get('/auth/google/redirect', [\App\Http\Controllers\SocialAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [\App\Http\Controllers\SocialAuthController::class, 'handleGoogleCallback']);

Route::get('/email/verify/{id}/{hash}', [\App\Http\Controllers\VerificationController::class, 'verify'])->name('verification.verify');

Route::middleware('throttle:6,1')->group(function () {
    Route::post('/email/verification-notification', [\App\Http\Controllers\VerificationController::class, 'resend']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);

    // Profile Management
    Route::put('/user/profile', [\App\Http\Controllers\UserController::class, 'updateProfile']);
    Route::put('/user/password', [\App\Http\Controllers\UserController::class, 'updatePassword']);
    Route::put('/user/addresses', [\App\Http\Controllers\UserController::class, 'updateAddresses']);
    // Orders Management
    Route::get('/orders', [\App\Http\Controllers\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\OrderController::class, 'show']);
    Route::get('/orders/{id}/invoice', [\App\Http\Controllers\OrderController::class, 'invoice']);

    // Favorites Management
    Route::get('/favorites', [\App\Http\Controllers\FavoriteController::class, 'index']);
    Route::post('/favorites', [\App\Http\Controllers\FavoriteController::class, 'store']);
    Route::delete('/favorites/{id}', [\App\Http\Controllers\FavoriteController::class, 'destroy']);

    // Returns Management
    Route::post('/returns', [\App\Http\Controllers\OrderReturnController::class, 'store']);

    // Reviews Management
    Route::post('/articles/{articleId}/reviews', [\App\Http\Controllers\ReviewController::class, 'store']);

    Route::post('/checkout/verify', [CheckoutController::class, 'verifyPayment']);
});

Route::middleware('throttle:10,1')->post('/checkout', [CheckoutController::class, 'createSession']);
Route::middleware('throttle:30,1')->get('/checkout/status/{trackingNumber}', [CheckoutController::class, 'status']);

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);
Route::get('/articles/{articleId}/reviews', [\App\Http\Controllers\ReviewController::class, 'index']);

Route::get('/size-guides/category/{categoryId}', [\App\Http\Controllers\SizeGuideController::class, 'getByCategory']);

Route::get('/promotions', [\App\Http\Controllers\Api\PromotionController::class, 'index']);
Route::get('/promotions/{slug}', [\App\Http\Controllers\Api\PromotionController::class, 'show']);

Route::middleware('throttle:10,1')->group(function () {
    Route::post('/track-order', [OrderTrackingController::class, 'track']);
    Route::post('/contact', [\App\Http\Controllers\ContactController::class, 'send']);
    Route::post('/newsletter', [\App\Http\Controllers\NewsletterController::class, 'subscribe']);
});
Route::get('/track-order/invoice', [OrderTrackingController::class, 'downloadInvoice']);
Route::post('/track-order/email-invoice', [OrderTrackingController::class, 'emailInvoice']);

Route::post('/promo-codes/validate', [\App\Http\Controllers\Api\PromoCodeController::class, 'validateCode']);

Route::get('/settings/hero', [HeroSettingsController::class, 'index']);
Route::get('/settings/marquee', [MarqueeSettingsController::class, 'index']);
Route::get('/settings/promo', [PromoSettingsController::class, 'index']);
Route::get('/settings/reassurance', [ReassuranceSettingsController::class, 'index']);
Route::get('/settings/footer', [FooterSettingsController::class, 'index']);
Route::get('/settings/contact', [ContactSettingsController::class, 'index']);
Route::get('/settings/site', [\App\Http\Controllers\Api\SiteSettingsController::class, 'index']);
Route::get('/settings/home-collection', [App\Http\Controllers\Api\HomeCollectionSettingController::class, 'index']);
Route::get('/settings/partners', [App\Http\Controllers\Api\PartnerSettingController::class, 'index']);
Route::get('/settings/brand', [\App\Http\Controllers\Api\BrandSettingsController::class, 'index']);
Route::get('/settings/home-savoir-faire', [\App\Http\Controllers\Api\HomeSavoirFaireSettingController::class, 'index']);
Route::post('/webhooks/cinetpay', [CheckoutController::class, 'webhook']);
Route::post('/webhooks/jeko', [CheckoutController::class, 'jekoWebhook']);

Route::get('/config', function () {
    return response()->json([
        'currency_rates' => \App\Models\CurrencyRate::all()
    ]);
});

