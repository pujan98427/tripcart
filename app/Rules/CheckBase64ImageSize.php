<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckBase64ImageSize implements ValidationRule
{
    public function __construct(private $maxSize){}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $decodedImage = base64_decode($value);

        // Get image size in kilobytes
        $imageSize = strlen($decodedImage);

        // Check if image is above max size
        if ($imageSize > $this->maxSize) {
            $fail('The :attribute exceeds the size of 2 MB.');
        }
    }
}
