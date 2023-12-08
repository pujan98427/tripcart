<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/{capture_route?}', function () {
    return view('app');
})->where('capture_route', '(.*)');
