<?php

use App\Http\Controllers\Frontend\ActivityController;
use App\Http\Controllers\Frontend\AuthorController;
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

Route::group(['middleware' => 'sub-domain'], function () {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');
    Route::get('/blog', [PostController::class, 'blog'])->name('agency.blog');
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
    Route::get('/blog/{slug}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/category/{slug}', [PostCategoryController::class, 'index'])->name('category.index');
    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });
    if ($agency = agency()) {
        Route::get('/', [PageController::class, 'customDomainIndex'])->name('agency.custom.home');
//        Route::get('/archive/{slug}', [PostCategoryController::class, 'customDomainShow'])->name('archive.show');

        Route::get('/checkout', [CheckoutController::class, 'customDomainIndex'])->name('custom.checkout');
        Route::post('/checkout', [CheckoutController::class, 'customDomainStore']);

        Route::prefix('payments')->group(function () {
            Route::get('success/{paymentId}', [PaymentController::class, 'customDomainSuccess'])->name('payments.custom.success');
            Route::get('cancel/{paymentId}', [PaymentController::class, 'customDomainCancel'])->name('payments.custom.cancel');
            Route::post('book', [PaymentController::class, 'customDomainBook'])->name('payments.custom.book');
            Route::get('fail', [PaymentController::class, 'customDomainFail'])->name('payments.custom.fail');
        });

        if (!app()->runningInConsole()) {
            $seo = Seo::whereUserId($agency->user_id)->first();
            $seoTrip = $seo->trip;
            $seoDestination = $seo->destination;
            $seoActivity = $seo->activity;
            $seoCategory = $seo->post_category;
            $seoPost = $seo->post;

            $searchClass = "App\Livewire\Search";

            Route::get("/explore/$seoTrip", $searchClass);

            Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
            Route::get("/explore/$seoActivity", [ActivityController::class, 'customDomainIndex']);
            Route::get("/explore/$seoDestination", [DestinationFrontController::class, 'customDomainIndex']);
            Route::get("/explore/$seoActivity/{activitySlug}", $searchClass);
            Route::get("/explore/$seoDestination/{destinationSlug}", $searchClass);
            Route::get("/explore/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
            Route::get("/explore/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
            Route::get('/explore/{slug}', [PageController::class, 'customDomainShow'])->name('page.show');
        }
        Route::get('/explore/{trip}/{slug}', [TripFrontController::class, 'customDomainTripDetail'])->name('trip.custom.detail');
    }else{
        if (!app()->runningInConsole()) {
            //SEO dynamic routing
            $agency = agency();
            if (!$agency) {
                return redirect(env('APP_URL'));
            }

            $seo = Seo::whereUserId($agency->user_id)->first();

            $seoTrip = $seo->trip;
            $seoDestination = $seo->destination;
            $seoActivity = $seo->activity;
            $seoCategory = $seo->post_category;
            $seoPost = $seo->post;

            $searchClass = "App\Livewire\Search";

            Route::get("/$seoTrip", $searchClass);

            Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
            Route::get("/explore/$seoActivity", [ActivityController::class, 'index']);
            Route::get("/explore/$seoDestination", [DestinationFrontController::class, 'index']);
            Route::get("/explore/$seoActivity/{activitySlug}", $searchClass);
            Route::get("/explore/$seoDestination/{destinationSlug}", $searchClass);
            Route::get("/explore/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
            Route::get("/explore/$seoPost", [PostController::class, 'blog'])->name('agency.blog');
            Route::get('/explore/{slug}', [PageController::class, 'show'])->name('page.show');
        }        
    }    
});