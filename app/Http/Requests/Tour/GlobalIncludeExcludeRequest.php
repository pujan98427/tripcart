<?php

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;

class GlobalIncludeExcludeRequest extends FormRequest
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
            'items.*.id' => 'nullable|integer',
            'items.*.title' => 'required|string',
            'items.*.order' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.title.required' => 'The title field is required.',
            'items.*.title.string' => 'The title field must be a string.',
            'items.*.order.integer' => 'The order field must be an integer.',
        ];
    }
}
