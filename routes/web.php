<?php

use App\Http\Controllers\Billing\BillingController;
use App\Http\Controllers\Billing\StripeCheckoutController;
use App\Http\Controllers\GalleryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/guest-password', function () {
    return view('guest-password');
})->name('password.page');
Route::post('/guest-password', [\App\Http\Controllers\Auth\AuthController::class, 'setGuestPassword'])->name('guest.password');

Route::get('/generate-thumbnail', [GalleryController::class, 'generateThumbnail'])->name('thumbnail');
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\AuthController::class, 'getResetPassword'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [\App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::get('/{planString}/stripe/checkout', [StripeCheckoutController::class, 'create'])->middleware('auth');
    Route::get('/checkout-success', [StripeCheckoutController::class, 'success'])->name('stripe-checkout-success');
    Route::get('/checkout-error', [StripeCheckoutController::class, 'error'])->name('stripe-checkout-error');
});

/**
 * Cron Jobs
 */
Route::get('/cron', [BillingController::class, 'sendTrialEndingNotification']);


require base_path('routes/dynamic.php');

Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
