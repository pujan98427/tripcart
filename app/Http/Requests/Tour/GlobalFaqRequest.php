<?php

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;

class GlobalFaqRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'faqs.*.question' => 'required',
            'faqs.*.answer' => 'required',
            'faqs.*.order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'faqs.*.question.required' => 'The question field is required.',
            'faqs.*.answer.required' => 'The answer field is required.',
        ];
    }
}
