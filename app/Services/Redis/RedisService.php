<?php

namespace App\Services\Redis;

use App\Utilities\CacheableModel;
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
        // If the value is null or empty, remove the key from the cache
        if (is_null($value) || $value === '' || (is_array($value) && empty($value)) || (is_object($value) && empty((array)$value))) {
            $this->delete($key);
            return false;
        }

        // Encode only if the value is an object or an array
        if (is_object($value) || is_array($value)) {
            $value = json_encode($value);
        }

        // Set the value with or without TTL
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
        if (!$this->exists($key)) {
            return null;
        }

        $value = Redis::get($key);

        // Attempt to decode JSON if applicable
        $decoded = json_decode($value, true);
        return (json_last_error() === JSON_ERROR_NONE) ? new CacheableModel($decoded) : $value;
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
        if (!$this->exists($key)) {
            return false;
        }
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

    public function hashGet($key, $hashField = null)
    {
        return Redis::hget($key, $hashField);
    }

    public function hashSet($key, $value, $hashField = null)
    {
        return Redis::hset($key, $hashField, $value);
    }

    public function setMultiple(array $payload)
    {
        return Redis::mset($payload);
    }

    public function getMultiple(array $keys)
    {
        return Redis::mget($keys);
    }
}
