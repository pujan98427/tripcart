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
use App\Livewire\Search;
use App\Models\Seo;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::group(['middleware' => 'sub-domain'], function () {
    Route::get('/', [PageController::class, 'index'])->name('agency.home');

    Route::get('search', Search::class);

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);

    Route::prefix('payments')->group(function () {
        Route::get('success/{paymentId}', [PaymentController::class, 'success'])->name('payments.success');
        Route::get('cancel/{paymentId}', [PaymentController::class, 'cancel'])->name('payments.cancel');
        Route::post('book', [PaymentController::class, 'book'])->name('payments.book');
        Route::get('fail', [PaymentController::class, 'fail'])->name('payments.fail');
    });

    //    Route::get('/{destination}', [DestinationFrontController::class, 'index']);
    //SEO dynamic routing
    $agency = agency();
    if (!$agency) {
        return redirect(env('APP_URL'));
    }
    $seo = Seo::whereUserId($agency->user_id)->first();

    $seoDestination = $seo->destination;
    $seoActivity = $seo->activity;
    $seoCategory = $seo->post_category;
    $seoPost = $seo->post;
    $searchClass = "App\Livewire\Search";

    Route::get('/author/{username}', [AuthorController::class, 'index'])->name('author.index');
    Route::get("/explore/$seoDestination", [DestinationFrontController::class, 'index']);
    Route::get("/explore/$seoActivity", [ActivityController::class, 'index']);
    Route::get("/explore/$seoActivity/{activitySlug}", $searchClass);
    Route::get("/explore/$seoDestination/{destinationSlug}", $searchClass);
    Route::get("/explore/$seoCategory/{slug}", [PostCategoryController::class, 'index'])->name('category.index');
    Route::get("/explore/$seoPost", [PostController::class, 'blog'])->name('agency.blog');

    Route::get('/explore/{slug}', [PageController::class, 'show'])->name('page.show'); //it works as route for page and post both
    Route::get('/explore/{trip}/{slug}', [TripFrontController::class, 'tripDetail'])->name("trip_and_blog.show");
});
