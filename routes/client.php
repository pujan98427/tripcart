<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\PaymentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

$agency = agency();
if ($agency) {
    $seo = $agency->seo;
    $clientAccount = data_get($seo, 'client_account');
    Route::group(['prefix' => "$clientAccount", 'as' => 'client.'], function () {
        Route::get("/", [ClientController::class, 'clientAccount'])->name('account');
        Route::get("/forget-password", [ClientController::class, 'forgotPassword'])->name('forgot.password');
        Route::get("/{remember_token}/forget-password", [ClientController::class, 'setForgotPassword'])->name('set.forgot.password');
        Route::get("/email/{slug}/verify", [ClientController::class, 'VerifyEmail'])->name('verify.email');
        Route::get("/set/{remember_token}/password", [ClientController::class, 'setPassword'])->name('set.password');
        Route::group(['middleware' => ['auth:client']], function () {
            Route::get("/dashboard", [DashboardController::class, 'index'])->name('dashboard');
            Route::any("/logout", [AuthController::class, 'logout'])->name('logout');
        });
    });
    Route::group(['prefix' => "api/v1/$clientAccount", 'as' => 'client.'], function () {
        Route::post("/forget-password-link", [ClientController::class, 'forgotPasswordLinker'])->name('forgot.password.link')->middleware('throttle:1,5');
        Route::post("/save-password/{remember_token}", [ClientController::class, 'savePassword'])->name('save.password');
        Route::post("/login", [AuthController::class, 'login'])->name('login');
        Route::post("/payment", [PaymentController::class, 'pay'])->name('pay')->middleware('throttle:1,1');
        Route::get('/onsite-checkout', [PaymentController::class, 'processOnSitePayment'])->name('onsite.checkout')->middleware('throttle:3,2');
    });

}
