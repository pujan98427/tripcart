<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\ClientController;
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
    Route::get("/$clientAccount", [ClientController::class, 'clientAccount'])->name('client.account');
    Route::get("/$clientAccount/forget-password", [ClientController::class, 'forgotPassword'])->name('client.forgot.password');
    Route::patch("/$clientAccount/forget-password-link", [ClientController::class, 'forgotPasswordLinker'])->name('client.forgot.password.link');
    Route::get("/$clientAccount/{remember_token}/forget-password", [ClientController::class, 'setForgotPassword'])->name('client.set.forgot.password');
    Route::patch("/$clientAccount/save-password/{remember_token}", [ClientController::class, 'savePassword'])->name('client.save.password');
    Route::get("/$clientAccount/email/{slug}/verify", [ClientController::class, 'VerifyEmail'])->name('client.verify.email');
    Route::get("/$clientAccount/set/{remember_token}/password", [ClientController::class, 'setPassword'])->name('client.set.password');  
    
    Route::patch("/$clientAccount/in-attempt", [AuthController::class, 'login'])->name('client.login');
    Route::patch("/$clientAccount/out-attempt", [AuthController::class, 'logout'])->name('client.logout');

    Route::middleware('auth:client')->get("/$clientAccount/dashboard", function () {
        return 'client.dashboard';
    })->name('client.dashboard');

}
