<?php

use App\Services\Redis\RedisService as AgencyRedisService;

class RedisService extends AgencyRedisService
{
    /**
     * Store a value in Redis for Agency with an optional expiration time.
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
     * Retrieve a value from Redis for Agency by its key.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     */
    public function get(string $key)
    {
        return parent::get($key);
    }

    /**
     * Remove a key from Redis for Agency.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        return parent::delete($key);
    }
}
