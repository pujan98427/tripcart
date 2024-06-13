<?php

use App\Http\Controllers\Billing\StripeCheckoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');


Route::middleware('auth')->group(function () {
    Route::get('/{planString}/stripe/checkout', [StripeCheckoutController::class, 'create'])->middleware('auth');
    Route::get('/trip/cart/checkout-success', [StripeCheckoutController::class, 'success'])->name('stripe-checkout-success');
    Route::get('/trip/cart/checkout-error', [StripeCheckoutController::class, 'error'])->name('stripe-checkout-error');
});
Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
