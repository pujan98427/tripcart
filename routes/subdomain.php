<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

$domain = env('HOSTING_DOMAIN');
Route::group(['domain' => "{account}.$domain"], function () {
    Route::get('/', function ($account) {
        return $account;
    });
});
