<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckBase64ImageMime implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value) || $value === "[]" || $value === "null") {
            return;
        }

        if(str_starts_with($value, 'https://') || str_starts_with($value, 'http://')) {
            return;
        }

        if (!str_starts_with($value, 'data:image')) {
            $fail('Invalid file format.');
            return;
        }

        if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $value)) {
            $fail('The image must be of type png, jpg, or jpeg.');
        }
    }
}
