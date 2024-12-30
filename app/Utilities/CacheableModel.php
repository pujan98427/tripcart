<?php

namespace App\Utilities;

use ArrayAccess;
use JsonSerializable;

class CacheableModel implements ArrayAccess, JsonSerializable
{
    protected $attributes;

    public function __construct(array $attributes = [])
    {
        $this->attributes = $this->wrapNested($attributes);
    }

    /**
     * Recursively wrap nested arrays in CacheableModel.
     *
     * @param mixed $value
     * @return mixed
     */
    protected function wrapNested($value)
    {
        if (is_array($value)) {
            return array_map(function ($item) {
                return is_array($item) ? new self($item) : $item;
            }, $value);
        }

        return $value;
    }

    // JsonSerializable: Convert the model to an array for JSON encoding
    public function jsonSerialize(): array
    {
        return $this->unwrapNested($this->attributes);
    }

    /**
     * Recursively unwrap CacheableModel to an array.
     *
     * @param mixed $value
     * @return mixed
     */
    protected function unwrapNested($value)
    {
        if (is_array($value)) {
            return array_map(function ($item) {
                return $item instanceof self ? $item->jsonSerialize() : $item;
            }, $value);
        }

        return $value;
    }

    // Access properties as object attributes
    public function __get($key)
    {
        return $this->attributes[$key] ?? null;
    }

    public function __set($key, $value)
    {
        $this->attributes[$key] = $this->wrapNested($value);
    }

    public function __isset($key)
    {
        return isset($this->attributes[$key]);
    }

    // ArrayAccess: Check if an offset exists
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->attributes[$offset]);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->attributes[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        $this->attributes[$offset] = $this->wrapNested($value);
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->attributes[$offset]);
    }
}
