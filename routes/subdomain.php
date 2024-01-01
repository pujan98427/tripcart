<?php

use App\Http\Controllers\Organization\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$domain = env('HOSTING_DOMAIN');
Route::group(['domain' => "{account}.$domain"], function () {
    Route::get('/', [HomeController::class, 'index']);
});
