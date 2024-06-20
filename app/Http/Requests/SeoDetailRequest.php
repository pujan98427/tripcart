<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeoDetailRequest extends FormRequest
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
            'seo_page_type_identifier' => ['required', 'string', 'min:1', 'max:255'],
            'title'                    => ['required', 'string', 'min:1', 'max:255'],
            'description'              => ['required', 'string', 'min:3'],
//            'description'              => [function ($attr, $value, $fail) {
//                if (empty(json_decode($value, true)["blocks"])) {
//                    $fail('Description is required');
//                }
//            }],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Title is required',
            'description.required' => 'Description is required',
        ];
    }
}
