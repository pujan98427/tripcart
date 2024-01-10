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
            'map_type' => ['nullable'],
            'gallery_id' => ['nullable', 'exists:galleries,id'],
        ];
    }
}
