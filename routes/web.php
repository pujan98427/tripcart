<?php

use App\Http\Controllers\Billing\BillingController;
use App\Http\Controllers\Billing\StripeCheckoutController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Redis\RedisController;
use App\Http\Controllers\Webhook\GetNetWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::post('/webhooks/get-net/handle', [GetNetWebhookController::class, 'handle'])->name('get-net.webhook');
Route::get('/guest-password', [\App\Http\Controllers\Auth\AuthController::class, 'getGuestPassword'])->name('password.page');
Route::post('/guest-password', [\App\Http\Controllers\Auth\AuthController::class, 'setGuestPassword'])->name('guest.password');

Route::get('/generate-thumbnail', [GalleryController::class, 'generateThumbnail'])->name('thumbnail');
Route::get('/generate-missing-thumbnail', [GalleryController::class, 'generateMissingThumbnail'])->name('missingthumbnail');
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\AuthController::class, 'getResetPassword'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [\App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.reset')->middleware('throttle:3,5');

Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/{planString}/stripe/checkout', [StripeCheckoutController::class, 'create'])->middleware('auth');
    Route::get('/checkout-success', [StripeCheckoutController::class, 'success'])->name('stripe-checkout-success');
    Route::get('/checkout-error/{plan}', [StripeCheckoutController::class, 'error'])->name('stripe-checkout-error');
});

require base_path('routes/dynamic.php');

Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
