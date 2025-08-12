<?php

use App\Http\Controllers\API\Integrations\V1\BookingController;
use App\Http\Controllers\API\Integrations\V1\CustomerController;
use App\Http\Controllers\API\Integrations\V1\FormController;
use App\Http\Controllers\API\Integrations\V1\PaymentController;
use App\Http\Controllers\API\Integrations\V1\TourController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.api', 'throttle:private-api-key'])->group(function () {
    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', [CustomerController::class, 'list']);
        Route::get('/{email}', [CustomerController::class, 'show']);
    });

    Route::group(['prefix' => 'bookings'], function () {
        Route::get('/', [BookingController::class, 'list']);
        Route::get('/{code}', [BookingController::class, 'show']);
    });

    Route::group(['prefix' => 'payments'], function () {
        Route::get('/', [PaymentController::class, 'list']);
        Route::get('/{code}', [PaymentController::class, 'show']);
    });

    Route::group(['prefix' => 'forms'], function () {
        Route::get('/{type}', [FormController::class, 'list']);
        Route::get('/{type}/{code}', [FormController::class, 'show']);
    });

    Route::group(['prefix' => 'tours'], function () {
        Route::get('/', [TourController::class, 'list']);
        Route::get('/{slug}', [TourController::class, 'show']);
    });
});
