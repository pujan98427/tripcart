<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class IncludeExcludeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'includes_title' => ['nullable', 'string', 'min:5', 'max:255'],
            'includes_list' => ['nullable'],
            'excludes_title' => ['nullable', 'string', 'min:5', 'max:255'],
            'excludes_list' => ['nullable'],
        ];
    }
}
