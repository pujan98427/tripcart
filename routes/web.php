<?php

use App\Http\Controllers\Frontend\ActivityFrontController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\TripFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
