<?php

namespace App\Services\Redis;

use Illuminate\Support\Facades\Redis;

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
            return Redis::ping();
        } catch (\Exception $e) {
            return 'Error pinging Redis: ' . $e->getMessage();
        }
    }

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
     * Retrieve a value from Redis by its key.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     */
    public function get(string $key)
    {
        return $this->exists($key) ? Redis::get($key) : null;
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

    /**
     * Remove a key from Redis.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        return Redis::del($key);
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
}