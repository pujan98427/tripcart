<?php

namespace App\Services\RateLimiter;

class RateLimiter
{
    public static function hit(string $key, int $limit): bool
    {
        $hits = cache()->get($key, 0);

        if ($hits >= $limit) {
            return false;
        }

        cache()->put($key, $hits + 1, now()->addHour());
        return true;
    }
}
