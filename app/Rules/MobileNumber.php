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
        // Ensure it's a valid mobile number (e.g., 10-15 digits, starting with a '+' optional)
        if (!preg_match('/^\+?[0-9]{10,15}$/', $value)) {
            $fail('The :attribute must be a valid mobile number.');
        }
    }

}
