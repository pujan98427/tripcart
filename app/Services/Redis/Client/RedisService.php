<?php

use App\Services\Redis\RedisService as ClientRedisService;

class RedisService extends ClientRedisService
{
    /**
     * Store a value in Redis for Client with an optional expiration time.
     *
     * @param string $key The key under which the value is stored.
     * @param mixed $value The value to store.
     * @param int|null $ttl Optional expiration time in seconds.
     * @return bool True if the operation was successful, false otherwise.
     */
    public function set(string $key, $value, ?int $ttl = null): bool
    {
        return parent::set($key, $value, $ttl);
    }

    /**
     * Retrieve a value from Redis for Client by its key.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     */
    public function get(string $key)
    {
        return parent::get($key);
    }

    /**
     * Remove a key from Redis for Client.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        return parent::delete($key);
    }

    /**
     * Get the Time-to-Live (TTL) of a key in seconds for Client.
     *
     * @param string $key The key to check the TTL for.
     * @return int|null TTL in seconds, or null if the key does not have an expiration.
     */
    public function ttl(string $key): ?int
    {
        return parent::ttl($key);
    }
    
    /**
     * Retrieve detailed information about a key in Redis for Client.
     *
     * @param string $key The key to retrieve information for.
     * @return array|null An associative array with key information or null if the key does not exist.
     */
    public function getInfo(string $key): ?array
    {
        return parent::getInfo($key);
    }
}
