<?php

namespace App\Services\Redis;

use Illuminate\Support\Facades\Redis;

class ServiceManager
{
    /**
     * Ping the Redis server to check the connection status.
     *
     * @return string Returns 'PONG' if the server is reachable, or an error message if the ping fails.
     */
    public function ping()
    {
        try {
            // Send PING command to Redis and return the response
            return Redis::ping();
        } catch (\Exception $e) {
            // Handle any exceptions that might occur (e.g., Redis connection errors)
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
        return [
            'key' => $key,
            'value' => $this->get($key), // Get the value of the key
            'ttl' => $this->ttl($key),   // Get TTL in seconds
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


    /**
     * Retrieve Redis server information.
     *
     * @param string|null $key The section of Redis information to retrieve (e.g., 'memory').
     *                          If null, retrieves all server information.
     * @return array|string An associative array containing the requested Redis server details,
     *                      or an error message if the key is invalid.
     */
    public function getRedisInfo(string $key = null)
    {
        if (!$key) {
            return Redis::info();
        }
        $validKeys = ['Server', 'Clients', 'Memory', 'Persistence', 'Stats', 'Replication', 'CPU', 'Modules', 'Cluster', 'Keyspace'];

        // Check if the provided key is valid
        if ($key && !in_array($key, $validKeys, true)) {
            return "Invalid key provided. Valid keys are: " . implode(', ', $validKeys);
        }

        // Fetch Redis info based on whether a specific key is provided or not
        $info = Redis::info($key);

        // If a specific key was provided, return the corresponding section
        if ($key) {
            // Return the section data if the key exists, otherwise return an empty array
            return isset($info[$key]) ? $info[$key] : [];
        }

        // If no key is provided, return all Redis server information
        return $info;
    }
    /**
     * Retrieve information about the Redis cluster.
     *
     * @return array|string Returns an associative array containing cluster information or an error message.
     */
    public function getClusterInfo()
    {
        try {
            // Execute the 'CLUSTER INFO' command
            return Redis::cluster('INFO');
        } catch (\Exception $e) {
            // Handle any exceptions that might occur (e.g., Redis connection issues)
            return 'Error retrieving cluster info: ' . $e->getMessage();
        }
    }

    /**
     * Retrieve the list of ACL users and their permissions, excluding password hashes.
     *
     * @return array|string An associative array containing ACL users and their permissions,
     *                      or an error message if the ACL command fails.
     */
    public function getAclUserPermissions()
    {
        try {
            // Run the ACL LIST command to get all ACL users
            $aclList = Redis::command('ACL', ['LIST']);

            // If the ACL list is empty or null, return an appropriate message
            if (empty($aclList)) {
                return "No ACL users found.";
            }

            // Initialize an array to store user-permission pairs
            $userPermissions = [];

            // Loop through each ACL entry and extract user and their permissions
            foreach ($aclList as $entry) {
                // Split the ACL entry by space
                $parts = explode(' ', $entry);

                // Check if the entry is valid and contains the necessary parts
                if (isset($parts[1]) && $parts[0] === 'user') {
                    // Extract the user
                    $user = $parts[1];

                    // Filter out password hashes (anything starting with #)
                    $filteredParts = array_filter($parts, function ($part) {
                        return strpos($part, '#') !== 0; // Exclude items starting with '#'
                    });

                    // Remove the 'user' and user name from the filtered array
                    array_shift($filteredParts); // Remove 'user'
                    array_shift($filteredParts); // Remove user name

                    // Join the remaining parts (permissions) back into a string
                    $permissions = implode(' ', $filteredParts);

                    // Store the user and their permissions
                    $userPermissions[$user] = $permissions;
                }
            }

            // Return the user-permission pairs
            return $userPermissions;
        } catch (\Exception $e) {
            // Handle any exceptions that might occur (e.g., Redis connection errors)
            return "Error retrieving ACL list: " . $e->getMessage();
        }
    }
}
