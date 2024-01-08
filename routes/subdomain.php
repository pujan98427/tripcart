<?php

use App\Http\Controllers\Organization\HomeController;
use App\Http\Middleware\SubdomainValidation;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$domain = env('HOSTING_DOMAIN');
Route::group(['domain' => "{account}.$domain"], function () {
    Route::get('/', [HomeController::class, 'index']);
})->middleware(SubdomainValidation::class);
