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

        $response = $next($request);

        // Do for all methods except GET
        if (strtoupper($request->method()) !== 'GET') {
            $path = '/' . ltrim($request->path(), '/');
            $ip = $request->ip();
            $userAgent = $request->header('User-Agent');

            // 🔁 Abusive detection
            $key = "abuse:{$ip}:{$path}";
            $count = Cache::increment($key);

            if ($count === 1) {
                Cache::put($key, 1, $this->window);
            }

            if ($count === $this->threshold + 1) {
                $log = now()->toDateTimeString() . " | [ABUSE] IP: $ip | Hits: $count | Path: $path | Agent: $userAgent";
                Log::channel('abuse')->warning($log);
            }

            // 🐢 Slow request detection
            $duration = microtime(true) - $startTime;

            if ($duration >= $this->slowThreshold) {
                $log = now()->toDateTimeString() . " | [SLOW] IP: $ip | Time: " . number_format($duration, 2) . "s | Path: $path | Agent: $userAgent";
                Log::channel('abuse')->warning($log);
            }
        }

        return $response;
    }
}
