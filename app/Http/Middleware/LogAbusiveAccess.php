<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LogAbusiveAccess
{
    protected int $threshold = 10; // request count
    protected int $window = 60;    // seconds
    protected float $slowThreshold = 3.0; // in seconds

    public function handle(Request $request, Closure $next)
    {
        $startTime = microtime(true);

        // Optionally, capture some context before handling the request
        $dbQueriesBefore = null;
        $memoryBefore = null;
        if (function_exists('app') && app()->bound('db')) {
            $dbQueriesBefore = count(app('db')->getQueryLog() ?? []);
        }
        if (function_exists('memory_get_usage')) {
            $memoryBefore = memory_get_usage();
        }

        $response = $next($request);

        $fullPath = $request->fullUrl();
        $path = '/' . ltrim($request->path(), '/');
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent');

        // Count requests per path (across all IPs)
        $pathKey = "abuse:path:{$path}";

        try {
            // Fix: Ensure the cache key is initialized with 0 if not present
            if (!Cache::has($pathKey)) {
                Cache::put($pathKey, 0, $this->window);
            }
            $pathCount = Cache::increment($pathKey);

            // Fix: Only set the expiration if this is the first request in the window
            if ($pathCount === 1) {
                Cache::put($pathKey, 1, $this->window);
            }

            if ($pathCount === $this->threshold) {
                $log = now()->toDateTimeString() . " | [ABUSE-PATH] Path: $fullPath | Hits: $pathCount | IP: $ip | Agent: $userAgent";
                Log::channel('abuse')->warning($log);
            }
        } catch (\Throwable $e) {
            Log::channel('abuse')->error('Error in LogAbusiveAccess (path counting): ' . $e->getMessage(), [
                'exception' => $e,
                'path' => $path,
                'ip' => $ip,
                'user_agent' => $userAgent,
            ]);
        }

        // 🐢 Slow request detection (per IP+path)
        $duration = microtime(true) - $startTime;

        try {
            if ($duration >= $this->slowThreshold) {
                // Try to gather more info about the reason for slowness
                $dbQueriesAfter = null;
                $dbQueryCount = null;
                if (function_exists('app') && app()->bound('db')) {
                    $dbQueriesAfter = count(app('db')->getQueryLog() ?? []);
                    if ($dbQueriesBefore !== null && $dbQueriesAfter !== null) {
                        $dbQueryCount = $dbQueriesAfter - $dbQueriesBefore;
                    }
                }
                $memoryAfter = function_exists('memory_get_usage') ? memory_get_usage() : null;
                $memoryDiff = ($memoryBefore !== null && $memoryAfter !== null) ? ($memoryAfter - $memoryBefore) : null;

                $reasonDetails = [];
                if ($dbQueryCount !== null) {
                    $reasonDetails[] = "DB Queries: $dbQueryCount";
                }
                if ($memoryDiff !== null) {
                    $reasonDetails[] = "Memory Change: " . number_format($memoryDiff / 1024, 2) . " KB";
                }
                // You can add more diagnostics here as needed

                $reasonString = count($reasonDetails) ? ' | Details: ' . implode(', ', $reasonDetails) : '';

                $log = now()->toDateTimeString() . " | [SLOW] IP: $ip | Time: " . number_format($duration, 2) . "s | Path: $fullPath | Agent: $userAgent" . $reasonString;
                Log::channel('abuse')->warning($log);
            }
        } catch (\Throwable $e) {
            Log::channel('abuse')->error('Error in LogAbusiveAccess (slow detection): ' . $e->getMessage(), [
                'exception' => $e,
                'path' => $path,
                'ip' => $ip,
                'user_agent' => $userAgent,
            ]);
        }

        return $response;
    }
}
