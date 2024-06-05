<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FeatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'params.redirection' => ['nullable', 'array'],
            'params.custom_script' => ['nullable', 'array'],
            'params.custom_css' => ['nullable', 'array'],
        ];
    }
}
