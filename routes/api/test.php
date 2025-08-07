<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('webhooks')->group(function () {
    Route::post('/', function () {
        Log::info('Tripcart webhook received', [
            'data' => request()->all(),
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Webhook received successfully',
        ]);
    });
});
