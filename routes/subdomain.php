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
$agency = Agency::where('custom_domain',"https://$url")->first();
if ($agency) {
    $domain = "$agency->custom_domain";
    Route::group(['domain' => "$domain"], function () use($domain) {
        Route::get('/', [PageController::class, 'index'])->name('agency.home')->defaults('account', $domain);
        Route::get('/blog', [PageController::class, 'blog'])->name('agency.blog')->defaults('account', $domain);

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout')->defaults('account', $domain);
        Route::post('/checkout', [CheckoutController::class, 'store'])->defaults('account', $domain);

        Route::prefix('payments')->group(function () use($domain) {
            Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success')->defaults('account', $domain);
            Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel')->defaults('account', $domain);
            Route::post('book', [PaymentController::class, 'book'])->name('payments.book')->defaults('account', $domain);
            Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail')->defaults('account', $domain);
        });

        if (!app()->runningInConsole()) {
            //SEO dynamic routing
            $domain = request()->getHttpHost();

            $agency = Agency::whereCustomDomain("https://$domain")->first();

            if (!$agency) {
                return redirect(env('APP_URL'));
            }

            $seo = Seo::whereUserId($agency->user_id)->first();

            $seoTrip = $seo->trip;
            $seoDestination = $seo->destination;
            $seoActivity = $seo->activity;

            $searchClass = "App\Livewire\Search";

            Route::get("/$seoTrip", $searchClass)->defaults('account', $domain);

            Route::get("/$seoActivity", [ActivityController::class, 'index'])->defaults('account', $domain);
            Route::get("/" . $seoActivity . "/{activitySlug}", $searchClass)->defaults('account', $domain);

            Route::get("/" . $seoDestination . "/{destinationSlug}", $searchClass)->defaults('account', $domain);
        }

        Route::get('/{destination}', [DestinationFrontController::class, 'index']);

        Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
    });
}else{
$domain = env('HOSTING_DOMAIN_URL');
Route::group(['domain' => "{account}.$domain"], function () {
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


    if (!app()->runningInConsole()) {
        //SEO dynamic routing
        $account = join('.', explode('.', $_SERVER['HTTP_HOST'], -2));

        $agency = Agency::whereDomain($account)->first();

        if (!$agency) {
            return redirect(env('APP_URL'));
        }

        $seo = Seo::whereUserId($agency->user_id)->first();

        $seoTrip = $seo->trip;
        $seoDestination = $seo->destination;
        $seoActivity = $seo->activity;

        $searchClass = "App\Livewire\Search";

        Route::get("/$seoTrip", $searchClass);

        Route::get("/$seoActivity", [ActivityController::class, 'index']);
        Route::get("/" . $seoActivity . "/{activitySlug}", $searchClass);

        Route::get("/" . $seoDestination . "/{destinationSlug}", $searchClass);
    }

    Route::get('/{destination}', [DestinationFrontController::class, 'index']);

    Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
})->middleware(SubdomainValidation::class);
}