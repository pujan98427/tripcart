<?php

namespace App\Services\Redis\Client;

use App\Services\Redis\RedisService as ClientRedisService;
use Illuminate\Support\Str;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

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
        return parent::set($this->formatKey($key), $value, $ttl);
    }

    /**
     * Retrieve a value from Redis for Client by its key.
     *
     * @param string $key The key to retrieve the value for.
     * @return mixed|null The value stored in Redis, or null if the key does not exist.
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function get(string $key): mixed
    {
        return parent::get($this->formatKey($key));
    }

    /**
     * Remove a key from Redis for Client.
     *
     * @param string $key The key to delete.
     * @return int The number of keys deleted.
     */
    public function delete(string $key): int
    {
        return parent::delete($this->formatKey($key));
    }

    /**
     * Get the Time-to-Live (TTL) of a key in seconds for Client.
     *
     * @param string $key The key to check the TTL for.
     * @return int|null TTL in seconds, or null if the key does not have an expiration.
     */
    public function ttl(string $key): ?int
    {
        return parent::ttl($this->formatKey($key));
    }

    /**
     * Retrieve detailed information about a key in Redis for Client.
     *
     * @param string $key The key to retrieve information for.
     * @return array|null An associative array with key information or null if the key does not exist.
     */
    public function getInfo(string $key): ?array
    {
        return parent::getInfo($this->formatKey($key));
    }

    /**
     * Delete all keys matching a specific pattern.
     *
     * @param string $pattern The pattern to match keys.
     * @return int The number of keys deleted.
     */
    public function deleteMatching(string $pattern): int
    {
        $key = $this->getDomainKeyPrefix() . '*' . $pattern;
        return parent::deleteMatching(str_replace('-', '_', $key));
    }

    /**
     * Format the key with the client domain prefix.
     *
     * @param string $key The key to format.
     * @return string The formatted key.
     */
    private function formatKey(string $key): string
    {
        return $this->getDomainKeyPrefix() . Str::snake(str_replace('-', '_', $key));
    }

    /**
     * Get the client-specific domain key prefix.
     *
     * @return string The client domain key prefix.
     */
    private function getDomainKeyPrefix(): string
    {
        return Str::snake(str_replace('-', '_', clientDomainKey())) . '_';
    }
}
