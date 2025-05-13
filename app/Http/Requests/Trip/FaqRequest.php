<?php

namespace App\Http\Requests\Trip;

use App\Rules\FaqDescriptionRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'min:2', 'max:255'],
            'faqs.*.title' => ['required', 'string', 'max:255'],
            'faqs.*.type' => ['required', 'string', Rule::in(['faq', 'subtitle', 'global-faq'])],
            'faqs.*.description' => [new FaqDescriptionRule()]
        ];
    }

    public function attributes(): array
    {
        return [
            'faqs.*.title' => 'title',
            'faqs.*.description' => 'description',
            'faqs.*.type' => 'type'
        ];
    }
}
