<?php

namespace App\Services\Redis\Agency;
use Illuminate\Support\Str;
use App\Services\Redis\RedisService as AgencyRedisService;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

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
        return parent::set($this->serviceKey($key), $value, $ttl);
    }


    /**
     * Retrieve a value from Redis for Agency by its key.
     *
     * @param  string  $key  The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function get(string $key): mixed
    {
        return parent::get($this->serviceKey($key));
    }

    /**
     * Remove a key from Redis for Agency.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        return parent::delete($this->serviceKey($key));
    }

    /**
     * Get the Time-to-Live (TTL) of a key in seconds for Agency.
     *
     * @param string $key The key to check the TTL for.
     * @return int|null TTL in seconds, or null if the key does not have an expiration.
     */
    public function ttl(string $key): ?int
    {
        return parent::ttl($this->serviceKey($key));
    }

    /**
     * Retrieve detailed information about a key in Redis for Agency.
     *
     * @param string $key The key to retrieve information for.
     * @return array|null An associative array with key information or null if the key does not exist.
     */
    public function getInfo(string $key): ?array
    {
        return parent::getInfo($this->serviceKey($key));
    }
    /**
     * Clear all agency cache from Redis.
     *
     * @return int The number of keys deleted.
     */
    public function flushAll(string $key=null): int
    {
        parent::flushAll($key?$this->serviceKey($key):clientDomainKey().'*');
        return parent::flushAll($key?$this->serviceKey($key):authUserDomainKey().'*');
    }
     /**
     * Delete all keys matching a specific pattern.
     *
     * @param string $pattern The pattern to match keys.
     * @return int The number of keys deleted.
     */
    public function deleteMatching(string $pattern): int
    {
        $key= Str::snake(str_replace('-', '_', authUserDomainKey())).'*'.$pattern;
        return parent::deleteMatching($key);
    }
    /**
     * Get the agency-specific domain key prefix.
     *
     * @param string $key The key to prepend the prefix to.
     * @return string The key with the agency domain prefix.
     */
    public function serviceKey(string $key): string
    {
        $key = authUserDomainKey() .'_'. $key;
        return Str::snake(str_replace('-', '_', $key));
    }
    public function getKey(): string
    {
        return Str::snake(str_replace('-', '_', authUserDomainKey()));
    }
}
