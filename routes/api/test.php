<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('webhooks')->group(function () {
    Route::any('/', function () {
        \Log::info('Tripcart webhook received', [
            'data' => request()->all(),
        ]);
        return response()->json([
            'message' => 'Hello World'
        ]);
    });
});
