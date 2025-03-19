<?php

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;

class ItineraryInfoRequest extends FormRequest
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
            'info.*.name' => 'required|string',
            'info.*.icon' => 'nullable|string',
            'info.*.placeholder' => 'nullable|string', 
            'info.*.status' => 'nullable|boolean'
        ];
    }

    public function messages(): array
    {
        return [
            'info.*.name.required' => 'The name field is required.',
            'info.*.icon.required' => 'The icon field is required.',
            'info.*.placeholder.required' => 'The placeholder field is required.',
            'info.*.status.required' => 'The status field is required.',
        ];
    }
}
