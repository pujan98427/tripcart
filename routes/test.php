<?php

use App\Http\Controllers\Redis\RedisController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Test Routes
|--------------------------------------------------------------------------
*/

Route::get('/redis-example', [RedisController::class, 'example']);

