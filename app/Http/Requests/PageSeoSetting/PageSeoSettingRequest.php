<?php

namespace App\Http\Requests\PageSeoSetting;

use Illuminate\Foundation\Http\FormRequest;

class PageSeoSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'seoable_id'     => ['required', 'numeric'],
            'agency_id'      => ['required', 'numeric'],
            'seoable_type'   => ['required', 'string'],
            'title'          => ['nullable', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'canonical_url'  => ['nullable', 'string'],
            'index'          => ['boolean'],
            'no_index'       => ['boolean'],
            'no_follow'      => ['boolean'],
            'no_archive'     => ['boolean'],
            'no_image_index' => ['boolean'],
            'no_snippet'     => ['boolean'],
        ];
    }
}
