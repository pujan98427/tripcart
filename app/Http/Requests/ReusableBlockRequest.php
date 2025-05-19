<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReusableBlockRequest extends FormRequest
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
            'title'        => ['required', 'string', 'max:255', Rule::unique('reusable_blocks')->where(function ($query) {
                return $query->where('agency_id', userAgency('id'));
            })->ignore($this->isMethod('put') ? $this->slug : null, 'slug')],
            'slug'         => ['required', 'string', 'max:255', Rule::unique('reusable_blocks')->where(function ($query) {
                return $query->where('agency_id', userAgency('id'));
            })->ignore($this->slug, 'slug')],
            'content'      => ['required', 'string', function ($attribute, $value, $fail) {
                // Check if value is a valid JSON string and not empty
                json_decode($value);
                if (json_last_error() !== JSON_ERROR_NONE || $value === '{}' || $value === '[]' || trim($value) === '') {
                    $fail('The ' . $attribute . ' is required.');
                }
            }],
            'sync_content' => 'required|boolean',
            'published'    => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'The title field is required.',
            'title.string'          => 'The title must be a string.',
            'title.max'             => 'The title may not be greater than 255 characters.',
            'slug.required'         => 'The slug field is required.',
            'slug.string'           => 'The slug must be a string.',
            'slug.max'              => 'The slug may not be greater than 255 characters.',
            'content.required'      => 'The content field is required.',
            'content.string'        => 'The content must be a string.',
            'sync_content.required' => 'The sync content field is required.',
            'sync_content.boolean'  => 'The sync content must be true or false.',
            'published.required'    => 'The published field is required.',
            'published.boolean'     => 'The published must be true or false.',
        ];
    }
}

