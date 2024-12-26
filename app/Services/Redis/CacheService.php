<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;

class CacheService
{
    /**
     * Set a value in Redis with an optional expiration time.
     *
     * @param string $key
     * @param mixed $value
     * @param int|null $ttl Time-to-live in seconds (optional)
     * @return bool
     */
    public function set(string $key, $value, int $ttl = null): bool
    {
        if ($ttl) {
            return Redis::setex($key, $ttl, $value);
        }
        return Redis::set($key, $value);
    }

    /**
     * Get a value from Redis.
     *
     * @param string $key
     * @return mixed|null
     */
    public function get(string $key)
    {
        return Redis::get($key);
    }
    /**
     * Check if a key exists in Redis and return its value if it does.
     *
     * @param string $key
     * @return mixed|null
     */
    public function getIfExists(string $key)
    {
        if ($this->exists($key)) {
            return $this->get($key);
        }
        return null;
    }

    /**
     * Check the Time-to-Live (TTL) of a key.
     *
     * @param string $key
     * @return int|null
     */
    public function ttl(string $key): ?int
    {
        $ttl = Redis::ttl($key);
        return $ttl >= 0 ? $ttl : null; // Return null if the key does not have an expiration.
    }

    /**
     * Delete a key from Redis.
     *
     * @param string $key
     * @return int The number of keys deleted (0 or 1).
     */
    public function delete(string $key): int
    {
        return Redis::del($key);
    }

    /**
     * Check if a key exists in Redis.
     *
     * @param string $key
     * @return bool
     */
    public function exists(string $key): bool
    {
        return Redis::exists($key) > 0;
    }
}
