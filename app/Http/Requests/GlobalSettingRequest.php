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
            'color_settings' => ['nullable', 'array'],
            'typography_settings' => ['nullable', 'array'],
            'button_settings' => ['nullable', 'array'],
            'scroll_to_top_settings' => ['nullable', 'array'],
        ];
    }
}
