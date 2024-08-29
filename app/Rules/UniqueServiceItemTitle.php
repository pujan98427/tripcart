<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class UniqueServiceItemTitle implements Rule
{
    protected $titles;

    public function __construct(array $titles)
    {
        $this->titles = $titles;
    }

    public function passes($attribute, $value)
    {
        // Find the index of the first occurrence of the value in the titles array
        $index = array_search($value, $this->titles);
        // If found, remove it from the array
        if ($index !== false) {
            unset($this->titles[$index]);
        }
        // Check if the value still exists in the remaining titles
        return !in_array($value, $this->titles);
    }

    public function message()
    {
        return 'The title must be unique within the service items.';
    }
}
