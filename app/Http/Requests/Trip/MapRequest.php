<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class MapRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string'],
            'iframe' => ['nullable', 'string'],
            'is_image' => ['nullable'],
            'gallery_id' => ['nullable', 'exists:galleries,id'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'is_image' => filter_var($this->input('is_image'), FILTER_VALIDATE_BOOLEAN)
        ]);
    }
}
