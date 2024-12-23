<?php

namespace App\Providers;

use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\CustomScriptComposer;
use App\Http\View\Composers\TranslationComposer;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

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
        $this->ensureStorageDirectoriesExist();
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
    }

    /**
     * Ensure storage/logs directory exists and has correct permissions.
     */
    protected function ensureStorageDirectoriesExist()
    {
        $paths = ['logs','framework/cache','framework/sessions','framework/testing','framework/views', 'app/public'];
        foreach($paths as $path){
            $permDir = storage_path($path);
            if (!File::exists($permDir)) {
                File::makeDirectory($permDir, 0777, true, true); // Create the directory with 777 permissions
                Log::info("New Directory : $permDir with permission 0777");
            }
    
            if (!is_writable($permDir)) {
                chmod($permDir, 0777); // Ensure the directory is writable
                Log::info("Permission reset 0777 to $permDir");
            }
        }
    }
}
