<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LogAbusiveAccess
{
    protected int $threshold = 10; // number of requests to same path within window
    protected int $window = 60;    // in seconds
    protected float $slowThreshold = 3.0; // threshold for slow requests (in seconds)

    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);

        $ip = $request->ip();
        $path = '/' . ltrim($request->path(), '/');
        $fullPath = $request->fullUrl();
        $userAgent = $request->header('User-Agent');

        // Cache abuse path hits
        $this->trackAbuse($path, $ip, $fullPath, $userAgent);

        // Pre-request memory and files
        $initialMemory = memory_get_usage(true);
        $initialFiles = get_included_files();
        $initialFileCount = count($initialFiles);

        // Enable DB query logging (for debug only, low performance overhead if small queries)
        if (app()->bound('db')) {
            app('db')->flushQueryLog();
            app('db')->enableQueryLog();
        }

        // Start controller timer
        $controllerStart = microtime(true);
        $response = $next($request);
        $controllerEnd = microtime(true);

        $totalDuration = microtime(true) - $startTime;
        $controllerDuration = $controllerEnd - $controllerStart;

        // Analyze after-response
        $queries = app('db')->getQueryLog();
        $queryCount = count($queries);
        $queryTime = collect($queries)->sum('time') / 1000; // ms to seconds

        $finalMemory = memory_get_usage(true);
        $memoryDiff = ($finalMemory - $initialMemory) / 1024; // in KB

        $finalFiles = get_included_files();
        $fileDiff = count($finalFiles) - $initialFileCount;
        $newFiles = array_diff($finalFiles, $initialFiles);

        // Only log if slow
        if ($totalDuration >= $this->slowThreshold) {
            $log = [
                'timestamp'     => now()->toDateTimeString(),
                'label'         => '[SLOW]',
                'ip'            => $ip,
                'duration'      => number_format($totalDuration, 3) . 's',
                'controller'    => number_format($controllerDuration, 3) . 's',
                'db_queries'    => $queryCount,
                'db_time'       => number_format($queryTime, 3) . 's',
                'memory_change' => number_format($memoryDiff, 2) . ' KB',
                'included_files'=> "+$fileDiff",
                'path'          => $fullPath,
                'agent'         => $userAgent,
            ];

            // Log top 3 new files (optional, limit log size)
            if ($fileDiff > 0) {
                $log['new_files'] = array_slice(array_values($newFiles), 0, 3);
            }

            Log::channel('abuse')->warning(json_encode($log, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        }

        return $response;
    }

    protected function trackAbuse(string $path, string $ip, string $fullPath, string $userAgent): void
    {
        try {
            $cacheKey = "abuse:path:$path";
            if (!Cache::has($cacheKey)) {
                Cache::put($cacheKey, 0, $this->window);
            }
            $count = Cache::increment($cacheKey);

            if ($count === 1) {
                Cache::put($cacheKey, 1, $this->window);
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
