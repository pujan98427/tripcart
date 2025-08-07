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

        RateLimiter::for('private-api-key', function (Request $request) {
            $apiKey = $request->header('X-API-Key');
            if (!$apiKey) {
                return Limit::none();
            }

            $limits = [];

            $perMinute = config('api_integrations.throttle.max_requests_per_minute');
            if ($perMinute) {
                $limits[] = Limit::perMinute($perMinute)->by($apiKey);
            }

            $perHour = config('api_integrations.throttle.max_requests_per_hour');
            if ($perHour) {
                $limits[] = Limit::perHour($perHour)->by($apiKey);
            }

            $perDay = config('api_integrations.throttle.max_requests_per_day');
            if ($perDay) {
                $limits[] = Limit::perDay($perDay)->by($apiKey);
            }

            return $limits;
        });

        $this->routes(function () {
            Route::middleware('web')->group(base_path('routes/webhooks.php'));
            Route::middleware('web')->group(base_path('routes/client.php'));
            Route::middleware('web')->prefix('api/integrations/v1')->group(base_path('routes/api/integrations/v1.php'));
            Route::middleware('web')->prefix('api/test')->group(base_path('routes/api/test.php'));
            Route::middleware('web')->prefix('api/v1')->group(base_path('routes/api_v1.php'));
            Route::middleware('web')->group(base_path('routes/general.php'));
            Route::middleware('web')->group(base_path('routes/preview.php'));
            Route::middleware('web')->group(base_path('routes/web.php'));
        });
    }
}
