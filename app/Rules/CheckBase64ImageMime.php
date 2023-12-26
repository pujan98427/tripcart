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
        if (empty($value) || $value === "[]") {
            return;
        }

        if (preg_match('/^data:image\/([^;]+);base64,/i', $value, $matches)) {
            $imageExtension = $matches[1];

            if (!in_array($imageExtension, ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'])) {
                $fail('The image must be of type png,webp, jpg or jpeg.');
            }
        } else {
            $fail('Invalid file format.');
        }
    }
}
