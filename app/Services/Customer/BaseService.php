<?php

namespace App\Services\Customer;

use Illuminate\Database\Eloquent\Model;

abstract class BaseService
{
    /**
     * Get all resources.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    abstract public function getAll();

    /**
     * Get a resource by ID.
     *
     * @param int $id
     * @return Model|null
     */
    abstract public function getById(int $id): ?Model;

    /**
     * Delete a resource by ID.
     *
     * @param int $id
     * @return bool
     */
    abstract public function delete(int $id): bool;
}
