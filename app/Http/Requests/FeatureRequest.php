<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FeatureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'redirection' => ['nullable', 'array'],
            'redirection.from' => ['nullable', 'url', 'max:150', Rule::unique("feature_redirections", "from")
                ->where(function ($query) {
                    $query->where("agency_id", auth()->user()->agency()->first()->id);
                })
                ->ignore($this->input('redirection.from'), "from")
            ],
            'redirection.to' => ['nullable', 'url', 'max:150'],
            'custom_script' => ['nullable', 'array'],
            'custom_css' => ['nullable', 'array'],
            'reCaptcha' => ['nullable', 'array'],
            'reCaptcha.site_key' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'redirection.from' => 'The same from url cannot be used for multiple redirections',
        ];
    }
}
