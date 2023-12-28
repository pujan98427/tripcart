<?php

namespace App\Http\Requests\Trip;

use App\Rules\CheckBase64ImageMime;
use App\Rules\CheckBase64ImageSize;
use Illuminate\Foundation\Http\FormRequest;

class MapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'iframe' => ['nullable', 'string'],
            'is_image' => ['nullable'],
            'image' => ['nullable', new CheckBase64ImageMime(), new CheckBase64ImageSize(2 * 1024 * 1024)],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'is_image' => filter_var($this->input('is_image'), FILTER_VALIDATE_BOOLEAN)
        ]);
    }
}
