<?php

use App\Http\Controllers\Client\ClientController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => ['exclude_vue_routes']], function () {
    $agency = agency();
    if ($agency) {
        $seo = $agency->seo;
        $clientAccount = data_get($seo, 'client_account');
        Route::patch('/client/save-password/{remember_token}', [ClientController::class, 'savePassword'])->name('client.save.password');
        Route::get("/client/email/{slug}/verify", [ClientController::class, 'VerifyEmail'])->name('client.verify.email');
        Route::get("/client/set/{remember_token}/password", [ClientController::class, 'setPassword'])->name('client.set.password');
        Route::get("/$clientAccount", [ClientController::class, 'clientAccount'])->name('client.account');
    }
});
