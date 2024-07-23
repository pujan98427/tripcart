<?php

use App\Http\Controllers\Billing\StripeCheckoutController;
use App\Http\Controllers\CacheController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/add-record', [CacheController::class, 'addCloudflareRecord']);
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\AuthController::class, 'getResetPassword'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [\App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.reset');

Route::middleware('auth')->group(function () {
    Route::get('/{planString}/stripe/checkout', [StripeCheckoutController::class, 'create'])->middleware('auth');
    Route::get('/checkout-success', [StripeCheckoutController::class, 'success'])->name('stripe-checkout-success');
    Route::get('/checkout-error', [StripeCheckoutController::class, 'error'])->name('stripe-checkout-error');
});

require base_path('routes/dynamic.php');

Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
