<?php

use App\Http\Controllers\API\Private\BookingController;
use App\Http\Controllers\API\Private\CustomerController;
use App\Http\Controllers\API\Private\FormController;
use App\Http\Controllers\API\Private\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.api', 'throttle:api-key'])->group(function () {

    // Bookings routes
    Route::prefix('bookings')->group(function () {
        Route::get('/', [BookingController::class, 'index']);
        Route::get('/{id}', [BookingController::class, 'show']);
    });

    // Customers routes
    Route::prefix('customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index']);
    });

    // Payments routes
    Route::prefix('payments')->group(function () {
    });

    // Forms routes
    Route::prefix('forms')->group(function () {
    });

});
