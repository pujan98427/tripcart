<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.api', 'throttle:private-api-key'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::get('/forms', [FormController::class, 'index']);
});
