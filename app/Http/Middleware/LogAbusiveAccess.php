<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LogAbusiveAccess
{
    protected int $threshold = 10; // abuse threshold
    protected int $window = 60;    // seconds
    protected float $slowThreshold = 3.0; // seconds

    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);

        $ip = $request->ip();
        $path = '/' . ltrim($request->path(), '/');
        $fullPath = $request->fullUrl();
        $userAgent = $request->header('User-Agent');

        // Count abusive hits to path
        $this->trackAbuse($path, $ip, $fullPath, $userAgent);

        // Pre-measurement
        $initialMemory = memory_get_usage(true);
        $initialFiles = get_included_files();
        $initialFileCount = count($initialFiles);

        // Enable DB logging
        if (app()->bound('db')) {
            app('db')->flushQueryLog();
            app('db')->enableQueryLog();
        }

        // Controller timer
        $controllerStart = microtime(true);
        $response = $next($request);
        $controllerEnd = microtime(true);

        // Post-measurement
        $endTime = microtime(true);
        $totalDuration = $endTime - $startTime;
        $controllerDuration = $controllerEnd - $controllerStart;

        // DB Metrics
        $queryCount = 0;
        $queryTime = 0.0;
        if (app()->bound('db')) {
            $queries = app('db')->getQueryLog();
            $queryCount = count($queries);
            $queryTime = collect($queries)->sum('time') / 1000; // ms to sec
        }

        $finalMemory = memory_get_usage(true);
        $memoryDiff = ($finalMemory - $initialMemory) / 1024;

        $finalFiles = get_included_files();
        $includedFileCount = count($finalFiles);
        $includedFileDiff = $includedFileCount - $initialFileCount;

        $newFiles = array_diff($finalFiles, $initialFiles);

        // Ignore debugbar files
        $filteredNewFiles = array_values(array_filter($newFiles, function ($file) {
            return strpos($file, '/vendor/barryvdh/laravel-debugbar') === false &&
                   strpos($file, '/vendor/php-debugbar') === false;
        }));

        if ($totalDuration >= $this->slowThreshold) {
            $context = [
                'timestamp'       => now()->toDateTimeString(),
                'label'           => '[SLOW]',
                'ip'              => $ip,
                'duration'        => number_format($totalDuration, 3) . 's',
                'controller'      => number_format($controllerDuration, 3) . 's',
                'db_queries'      => $queryCount,
                'db_time'         => number_format($queryTime, 3) . 's',
                'memory_change'   => number_format($memoryDiff, 2) . ' KB',
                'included_files'  => "+$includedFileDiff",
                'path'            => $fullPath,
                'agent'           => $userAgent,
            ];

            if (count($filteredNewFiles) > 0) {
                $context['new_files'] = array_slice($filteredNewFiles, 0, 3);
            }

            Log::channel('abuse')->warning('Context:', $context);
        }

        return $response;
    }

    protected function trackAbuse(string $path, string $ip, string $fullPath, string $userAgent): void
    {
        try {
            $key = "abuse:path:$path";
            if (!Cache::has($key)) {
                Cache::put($key, 0, $this->window);
            }
            $count = Cache::increment($key);

            if ($count === 1) {
                Cache::put($key, 1, $this->window);
            }

            if ($count === $this->threshold) {
                Log::channel('abuse')->warning(now()->toDateTimeString() . " | [ABUSE-PATH] Path: $fullPath | Hits: $count | IP: $ip | Agent: $userAgent");
            }
        } catch (\Throwable $e) {
            Log::channel('abuse')->error('Error tracking abuse', [
                'exception' => $e->getMessage(),
                'path' => $path,
                'ip' => $ip,
                'agent' => $userAgent
            ]);
        }
    }
}
