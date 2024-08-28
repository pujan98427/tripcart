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
        return !in_array($value, $this->titles);
    }

    public function message()
    {
        return 'The title must be unique within the service items.';
    }
}
