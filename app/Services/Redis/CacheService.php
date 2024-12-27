<?php

namespace App\Services\Redis;

use Illuminate\Support\Facades\Redis;

class CacheService
{
    /**
     * Store a value in Redis with an optional expiration time.
     *
     * @param string $key The key under which the value is stored.
     * @param mixed $value The value to store.
     * @param int|null $ttl Optional expiration time in seconds.
     * @return bool True if the operation was successful, false otherwise.
     */
    public function set(string $key, $value, ?int $ttl = null): bool
    {
        $response = $ttl
            ? Redis::setex($key, $ttl, $value)
            : Redis::set($key, $value);

        return (string)$response === 'OK';
    }

    /**
     * Retrieve a value from Redis by its key, checking if the key exists.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     */
    public function get(string $key)
    {
        return $this->exists($key) ? Redis::get($key) : null;
    }

    /**
     * Alias for the `get` method.
     *
     * @param string $key The key to check and retrieve.
     * @return mixed|null The value if the key exists, or null otherwise.
     */
    public function getIfExists(string $key)
    {
        return $this->get($key);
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

        $type = Redis::type($key); // Retrieve the type of the key
        $ttl = $this->ttl($key);   // Get TTL in seconds
        $value = $this->get($key); // Get the value of the key

        return [
            'key' => $key,
            'type' => $type,
            'value' => $value,
            'ttl' => $ttl,
        ];
    }


    /**
     * Get the Time-to-Live (TTL) of a key in seconds.
     *
     * @param string $key The key to check the TTL for.
     * @return int|null TTL in seconds, or null if the key does not have an expiration.
     */
    public function ttl(string $key): ?int
    {
        $ttl = Redis::ttl($key);
        return $ttl >= 0 ? $ttl : null;
    }

    /**
     * Remove a key from Redis.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted (0 if the key does not exist, 1 if deleted).
     */
    public function delete(string $key): int
    {
        return Redis::del($key);
    }

    /**
     * Check if a key exists in Redis.
     *
     * @param string $key The key to check for existence.
     * @return bool True if the key exists, false otherwise.
     */
    public function exists(string $key): bool
    {
        return Redis::exists($key) > 0;
    }
}
