<?php

use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dynamic Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['domain-validator', 'redirection']], function () {
    if (agency()) {
        if (!app()->runningInConsole()) {
            Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
        }
        Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
    }
});
