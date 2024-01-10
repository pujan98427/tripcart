<?php

use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/trip/trip-detail', [TripFrontController::class, 'tripDetailTest'])->name('trip.detail');


Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
