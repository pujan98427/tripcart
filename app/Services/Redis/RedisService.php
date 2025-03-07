<?php

namespace App\Services\Redis;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class RedisService
{
    /**
     * Ping the Redis server to check the connection status.
     *
     * @return string Returns 'PONG' if the server is reachable, or an error message if the ping fails.
     */
    public function ping()
    {
        try {
            if (env('CACHE_DRIVER') == 'redis') {
                return Redis::ping();
            }
            return NULL;
        } catch (\Exception $e) {
            return 'Error pinging Redis: ' . $e->getMessage();
        }
    }

    /**
     * Store a value in the cache with an optional expiration time.
     *
     * @param string $key
     * @param mixed $value
     * @param int|null $ttl TTL in seconds. Defaults to 1 day (86400 seconds) if not provided.
     * @return bool
     */
    public function set(string $key, $value, ?int $ttl = null): bool
    {
        // Default TTL to 1 day (86400 seconds) if not provided
        $ttl = $ttl ?? 86400;

        // If the value is null or empty, remove the key from the cache
        if (is_null($value) || $value === '' || (is_array($value) && empty($value)) || (is_object($value) && empty((array)$value))) {
            $this->delete($key);
            return false;
        }

        return Cache::put($key, $value, $ttl);
    }


    /**
     * Retrieve a value from Redis by its key.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     */
    public function get(string $key)
    {
        if (!$this->exists($key)) {
            return null;
        }
        return Cache::get($key);
    }

    /**
     * Check if a key exists in Redis.
     *
     * @param string $key The key to check for existence.
     * @return bool True if the key exists, false otherwise.
     */
    public function exists(string $key): bool
    {
        return Cache::has($key);
    }

    /**
     * Remove a key from Redis.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        if (!$this->exists($key)) {
            return false;
        }
        return Cache::forget($key);
    }

    public function flushAll(string $pattern): int
    {
        if (env('CACHE_DRIVER') !== 'redis') {
            Artisan::call('optimize:clear');
            Artisan::call('cache:clear');
            return true;
        }

        Redis::select(config('database.redis.cache.database', 1));
        $cursor = 0;
        $keys = [];
        $prefix = env('REDIS_PREFIX') . slug(env('APP_NAME')) . "_cache_:$pattern" . (!str_ends_with($pattern, '*') ? '*' : '');
        do {
            [$cursor, $foundKeys] = Redis::scan($cursor, 'match', $prefix);
            if (!empty($foundKeys)) {
                $keys = array_merge($keys, $foundKeys);
            }
        } while ($cursor != 0);

        if (empty($keys)) {
            return 0;
        }

        foreach ($keys as $key) {
            Cache::forget(Str::afterLast($key, '_cache_:'));
        }

        return count($keys);
    }


    /**
     * Retrieve detailed information about a key in Redis.
     *
     * @param string $key The key to retrieve information for.
     * @return array|null An associative array with key information or null if the key does not exist.
     */
    public function getInfo(string $key): ?array
    {
        if (!$this->exists($key)) {
            return null;
        }
        return [
            'key' => $key,
            'value' => $this->get($key),
            'ttl' => $this->ttl($key),
        ];
    }

    /**
     * Delete all keys matching "{prefix}*-{pattern}".
     *
     * @param string $pattern The pattern to match keys.
     * @return int The number of keys deleted.
     */
    public function deleteMatching(string $pattern): int
    {
        if (env('CACHE_DRIVER') !== 'redis') {
            Artisan::call('optimize:clear');
            Artisan::call('cache:clear');
            return true;
        }

        Redis::select(config('database.redis.cache.database', 1));
        $cursor = 0;
        $keys = [];
        $prefix = env('REDIS_PREFIX') . slug(env('APP_NAME')) . "_cache_:$pattern";
        do {
            [$cursor, $foundKeys] = Redis::scan($cursor, 'match', $prefix);
            if (!empty($foundKeys)) {
                $keys = array_merge($keys, $foundKeys);
            }
        } while ($cursor != 0);

        if (empty($keys)) {
            return 0;
        }

        foreach ($keys as $key) {
            Cache::forget(Str::afterLast($key, '_cache_:'));
        }

        return count($keys);
    }

    /**
     * Get the Time-to-Live (TTL) of a key in seconds.
     *
     * @param string $key The key to check the TTL for.
     * @return int|null TTL in seconds, or null if the key does not have an expiration.
     */
    public function ttl(string $key): ?int
    {
        if (env('CACHE_DRIVER') == 'redis') {
            $ttl = Redis::ttl($key);
            return $ttl >= 0 ? $ttl : null;
        }
        return null;
    }
}
