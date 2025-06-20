<?php

use App\Http\Controllers\Webhook\StripeWebhookController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dynamic Routes
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'webhooks', 'as' => 'webhooks.'], function () {
    Route::group(['prefix' => 'stripe', 'as' => 'stripe.'], function () {
        Route::post('/handle', [StripeWebhookController::class, 'handle'])->name('handle');
    });
});
