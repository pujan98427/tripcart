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
            'params.color_setting' => ['nullable', 'array'],
            'params.typography_setting' => ['nullable', 'array'],
            'params.button_setting' => ['nullable', 'array'],
            'params.scroll_to_top_setting' => ['nullable', 'array'],
        ];
    }
}
