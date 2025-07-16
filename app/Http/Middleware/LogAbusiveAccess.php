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
        $includedFilesBefore = null;
        $includedFilesCountBefore = null;
        if (function_exists('app') && app()->bound('db')) {
            // Enable query log if not already enabled
            $db = app('db');
            if (method_exists($db, 'enableQueryLog')) {
                $db->enableQueryLog();
            }
            $dbQueriesBefore = count($db->getQueryLog() ?? []);
        }
        if (function_exists('memory_get_usage')) {
            $memoryBefore = memory_get_usage();
        }
        // Track included files before request
        if (function_exists('get_included_files')) {
            $includedFilesBefore = get_included_files();
            $includedFilesCountBefore = count($includedFilesBefore);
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
                    $db = app('db');
                    $dbQueriesAfter = count($db->getQueryLog() ?? []);
                    if ($dbQueriesBefore !== null && $dbQueriesAfter !== null) {
                        $dbQueryCount = $dbQueriesAfter - $dbQueriesBefore;
                    }
                }
                $memoryAfter = function_exists('memory_get_usage') ? memory_get_usage() : null;
                $memoryDiff = ($memoryBefore !== null && $memoryAfter !== null) ? ($memoryAfter - $memoryBefore) : null;

                // Track included files after request
                $includedFilesAfter = function_exists('get_included_files') ? get_included_files() : null;
                $includedFilesCountAfter = is_array($includedFilesAfter) ? count($includedFilesAfter) : null;
                $includedFilesDiff = null;
                $newIncludedFiles = [];
                if ($includedFilesBefore !== null && $includedFilesAfter !== null) {
                    $includedFilesDiff = $includedFilesCountAfter - $includedFilesCountBefore;
                    $newIncludedFiles = array_diff($includedFilesAfter, $includedFilesBefore);
                }

                $reasonDetails = [];
                if ($dbQueryCount !== null) {
                    $reasonDetails[] = "DB Queries: $dbQueryCount";
                }
                if ($memoryDiff !== null) {
                    $reasonDetails[] = "Memory Change: " . number_format($memoryDiff / 1024, 2) . " KB";
                }
                if ($includedFilesDiff !== null && $includedFilesDiff > 0) {
                    $reasonDetails[] = "Included Files: +$includedFilesDiff";
                    // Optionally, log the actual new files (limit to 5 for brevity)
                    if (!empty($newIncludedFiles)) {
                        $reasonDetails[] = "New Files: " . implode(', ', array_slice($newIncludedFiles, 0, 5)) . (count($newIncludedFiles) > 5 ? ', ...' : '');
                    }
                }
                // You can add more diagnostics here as needed

                $reasonString = count($reasonDetails) ? ' | Details: ' . implode(', ', $reasonDetails) : '';

                // Force log to be written to the abuse log file
                Log::channel('abuse')->warning(
                    now()->toDateTimeString() . " | [SLOW] IP: $ip | Time: " . number_format($duration, 2) . "s | Path: $fullPath | Agent: $userAgent" . $reasonString
                );

                // Also log to the default log file for debugging if needed
                Log::warning(
                    "[SLOW] IP: $ip | Time: " . number_format($duration, 2) . "s | Path: $fullPath | Agent: $userAgent" . $reasonString
                );
            }
        } catch (\Throwable $e) {
            Log::channel('abuse')->error('Error in LogAbusiveAccess (slow detection): ' . $e->getMessage(), [
                'exception' => $e,
                'path' => $path,
                'ip' => $ip,
                'user_agent' => $userAgent,
            ]);
            // Also log to the default log for debugging
            Log::error('Error in LogAbusiveAccess (slow detection): ' . $e->getMessage(), [
                'exception' => $e,
                'path' => $path,
                'ip' => $ip,
                'user_agent' => $userAgent,
            ]);
        }

        return $response;
    }
}
