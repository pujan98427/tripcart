<?php

namespace App\Providers;

use App\Models\Payment;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
        //Rate limit for exporting data to pdf
        RateLimiter::for('export', function (Request $request) {
            return Limit::perMinute(6)->by($request->user()?->id ?: $request->ip());
        });
        //Rate limit for sending testing email in notification sequence
        RateLimiter::for('emailsPerMinute', function ($request) {
            return Limit::perMinute(1)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('emailsPerHour', function ($request) {
            return Limit::perHour(20)->by($request->user()?->id ?: $request->ip());
        });

        // Change encrypted paymentId to Model for controller model binding
        Route::bind('paymentId', function ($value) {
            return Payment::where('id', decrypt($value))->firstOrFail();
        });

        $this->routes(function () {
            Route::middleware('web')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->prefix('api/v1')
                ->group(base_path('routes/api_v1.php'));

            if ($this->app->environment('local') && !env('LOCAL_SUBDOMAIN_SETUP')) {
                Route::middleware('web')->group(base_path('routes/local_subdomain.php'));
            } else {
                Route::middleware('web')->group(base_path('routes/subdomain.php'));
            }

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
