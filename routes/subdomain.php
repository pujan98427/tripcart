<?php

use App\Http\Controllers\Frontend\ActivityController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\DestinationFrontController;
use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\PostCategoryController;
use App\Http\Controllers\Frontend\PostController;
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
$agency = Agency::where('custom_domain', "https://$url")->first();
if ($agency) {
    $domain = "$agency->custom_domain";
    Route::group(['domain' => "$domain"], function () {
        Route::get('/', [PageController::class, 'customDomainIndex'])->name('agency.custom.home');
//        Route::get('/blog', [PageController::class, 'customDomainBlog'])->name('agency.custom.blog');
        Route::get('/blog', [PageController::class, 'blog'])->name('agency.blog');
        Route::get('/posts', [PostController::class, 'customDomainIndex'])->name('posts.index');
        Route::get('/blog/{slug}', [PostController::class, 'customDomainShow'])->name('posts.show');
        Route::get('/archive', [PostCategoryController::class, 'customDomainIndex'])->name('archive.index');
        Route::get('/archive/{slug}', [PostCategoryController::class, 'customDomainShow'])->name('archive.show');

        Route::get('/checkout', [CheckoutController::class, 'customDomainIndex'])->name('custom.checkout');
        Route::post('/checkout', [CheckoutController::class, 'customDomainStore']);

        Route::prefix('payments')->group(function () {
            Route::get('success/{paymentId}', [PaymentController::class, 'customDomainSuccess'])->name('payments.custom.success');
            Route::get('cancel/{paymentId}', [PaymentController::class, 'customDomainCancel'])->name('payments.custom.cancel');
            Route::post('book', [PaymentController::class, 'customDomainBook'])->name('payments.custom.book');
            Route::get('fail', [PaymentController::class, 'customDomainFail'])->name('payments.custom.fail');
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

            Route::get("/$seoTrip", $searchClass);

            Route::get("/$seoActivity", [ActivityController::class, 'customDomainIndex']);
            Route::get("/$seoDestination", [DestinationFrontController::class, 'customDomainIndex']);
            Route::get("/" . $seoActivity . "/{activitySlug}", $searchClass);

            Route::get("/" . $seoDestination . "/{destinationSlug}", $searchClass);
            Route::get('{slug}', [PageController::class, 'customDomainShow'])->name('page.show');
        }


        Route::get('/{trip}/{slug}', [TripFrontController::class, 'customDomainTripDetail'])->name('trip.custom.detail');
    })->middleware(SubdomainValidation::class);
} else {
    $domain = env('HOSTING_DOMAIN_URL');
    Route::group(['domain' => "{account}.$domain"], function () {
        Route::get('/', [PageController::class, 'index'])->name('agency.home');
        Route::get('/blog', [PageController::class, 'blog'])->name('agency.blog');
        Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');
        Route::get('/archive', [Postcategorycontroller::class, 'index'])->name('archive.index');
        Route::get('/archive/{slug}', [Postcategorycontroller::class, 'show'])->name('archive.show');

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
            Route::get("/$seoDestination", [DestinationFrontController::class, 'index']);
            Route::get("/" . $seoActivity . "/{activitySlug}", $searchClass);

            Route::get("/" . $seoDestination . "/{destinationSlug}", $searchClass);
            Route::get('{slug}', [PageController::class, 'show'])->name('page.show');
        }

        Route::get('/{destination}', [DestinationFrontController::class, 'index']);
        Route::get('{slug}', [PageController::class, 'show'])->name('page.show');

        Route::get('/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name('trip.detail');
    })->middleware(SubdomainValidation::class);
}
