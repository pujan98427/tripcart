<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GlobalSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'params.color_settings' => ['nullable', 'array'],
            'params.typography_settings' => ['nullable', 'array'],
            'params.button_settings' => ['nullable', 'array'],
            'params.scroll_to_top_settings' => ['nullable', 'array'],
        ];
    }
}
