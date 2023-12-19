<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faqs.*.title' => ['required', 'string', 'max:255'],
            'faqs.*.description' => ['required', 'string', 'min:5']
        ];
    }

    public function attributes(): array
    {
        return [
            'faqs.*.title' => 'title',
            'faqs.*.description' => 'description'
        ];
    }
}
