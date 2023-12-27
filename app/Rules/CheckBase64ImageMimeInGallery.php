<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckBase64ImageMimeInGallery implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @throws \JsonException
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($value)) {
            return;
        }

        $images = json_decode($value, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($images)) {
            $fail('Invalid image format.');
            return;
        }

        foreach ($images as $image) {
            $url = $image['url'] ?? null;

            if (empty($url) || !str_starts_with($url, 'data:image')) {
                $fail('Invalid file format for one or more images.');
                return;
            }

            if (!preg_match('/^data:image\/(jpeg|jpg|png);base64,/', $url)) {
                $fail('One or more images must be of type png, jpg, or jpeg.');
                return;
            }
        }
    }

}
