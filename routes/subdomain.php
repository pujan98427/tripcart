<?php

use App\Http\Controllers\Frontend\ActivityController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\TripFrontController;
use App\Http\Middleware\SubdomainValidation;
use App\Models\Agency;
use App\Models\Seo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
$url = request()->getHttpHost();

// Check if the request matches a custom domain in the database
$agency = Agency::where('custom_domain', "https://$url")->first();

if ($agency) {
    $domain = $agency->custom_domain;
} else {
    $domain = env('HOSTING_DOMAIN_URL');
}

// Determine the subdomain part if the domain is not a custom domain
$subdomain = null;
if (!$agency) {
    $parts = explode('.', $url);
    if (count($parts) > 2) {
        $subdomain = $parts[0];
    }
}

Route::group(['domain' => ($subdomain ? '{account}.' : '') . $domain], function () use ($agency) {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');
    Route::get('/blog', [PageController::class, 'blog'])->name('agency.blog');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });

    if (!app()->runningInConsole() && $agency) {
        // SEO dynamic routing
        $seo = Seo::whereUserId($agency->user_id)->first();

        if ($seo) {
            $seoTrip = $seo->trip;
            $seoDestination = $seo->destination;
            $seoActivity = $seo->activity;

            $searchClass = "App\Livewire\Search";

            Route::get("/$seoTrip", $searchClass);
            Route::get("/$seoActivity", [ActivityController::class, 'index']);
            Route::get("/$seoActivity/{activitySlug}", $searchClass);
            Route::get("/$seoDestination/{destinationSlug}", $searchClass);
        }
    }

    Route::get('/{destination}', [DestinationFrontController::class, 'index']);
    Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
})->middleware(SubdomainValidation::class);
