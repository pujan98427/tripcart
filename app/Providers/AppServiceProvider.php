<?php

namespace App\Providers;

use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\CustomScriptComposer;
use App\Http\View\Composers\TranslationComposer;
use App\Repositories\CurrencyExchange\CurrencyExchange;
use App\Repositories\CurrencyExchange\ExchangeRateApi;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Opcodes\LogViewer\Facades\LogViewer;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CurrencyExchange::class, ExchangeRateApi::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Str::macro('slugify', function ($modelClass, ...$args) {
            $slugField = 'slug';

            $slugString = Arr::join(Arr::map($args, fn($a) => Str::lower(Str::replace(' ', '-', $a))), '-');

            $count = $modelClass::where($slugField, $slugString)->count();

            if ($count) {
                $slugString .= '-'. Str::lower(Str::random(4));
            }

            return $slugString;
        });
        // Register the view composer
        View::composer(
            '*', // This means the composer will be applied to all views
            CustomScriptComposer::class
        );
        View::composer(
            '*', // This means the composer will be applied to all views
            TranslationComposer::class
        );
        // Log viewer permission to run in production
        LogViewer::auth(function ($request) {
            return $request->user()
                && in_array($request->user()->email, config('travel-sass.log_accessing_emails'));
        });
    }
}
