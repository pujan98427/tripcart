<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MobileNumber implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Remove spaces and hyphens for digit count check
        $normalized = preg_replace('/[\s\-–]+/', '', $value);

        // Must start with '+', allow spaces/hyphens, and have 7-15 digits after '+'
        if (!preg_match('/^\+[\d\s\-–]{7,20}$/', $value) || !preg_match('/^\+\d{7,15}$/', $normalized)) {
            $fail('Enter a valid mobile number with country code, starting with + and 7-15 digits.');
        }
    }
}
