<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class CacheViteAssets extends Command
{
    protected $signature = 'cache:vite-assets';
    protected $description = 'Clear and cache Vite JS and SCSS files';

    public function handle()
    {
        $this->info('Clearing old Vite assets cache...');

        // Clear existing cache for JS and CSS files
        $keys = Cache::get('vite:cached-keys', []); // Retrieve cached keys
        foreach ($keys as $key) {
            Cache::forget($key);
            $this->info("Cleared: $key");
        }

        // Reset the cache key list
        Cache::forget('vite:cached-keys');
        $cachedKeys = [];

        $this->info('Caching new Vite assets...');

        // Path to Vite manifest file
        $manifestPath = public_path('build/manifest.json');
        if (!File::exists($manifestPath)) {
            $this->error('Vite manifest file not found.');
            return;
        }

        $manifest = json_decode(File::get($manifestPath), true);

        // Loop through and cache JS and CSS files
        foreach ($manifest as $file => $data) {
            if (str_ends_with($file, '.js') || str_ends_with($file, '.scss') || str_ends_with($file, '.css')) {
                $assetPath = public_path('build/' . $data['file']);
                if (File::exists($assetPath)) {
                    $content = File::get($assetPath);

                    // Create a unique cache key
                    $cacheKey = "vite:asset:{$file}";
                    Cache::put($cacheKey, $content, now()->addDay()); // Cache content for 1 day
                    $cachedKeys[] = $cacheKey; // Keep track of cache keys

                    $this->info("Cached: {$file}");
                }
            }
        }

        // Store the new cache key list
        Cache::put('vite:cached-keys', $cachedKeys, now()->addDay());

        $this->info('Vite assets cache updated successfully.');
    }
}
