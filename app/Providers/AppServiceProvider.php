<?php

namespace App\Providers;

use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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

    }
}
