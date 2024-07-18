<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomFormRequest extends FormRequest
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
            'title'               => ['required', 'string', 'max:255'],
            'slug'                => ['required', 'string', 'max:255', Rule::unique("custom_forms")->ignore($this->slug, 'slug')],
            'is_active'           => ['required'],
            'form_fields'         => ['required'],
            'form_fields.*.label' => ['required', 'string', 'max:255'],
            'form_settings'       => ['required'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }

    public function attributes(): array
    {
        return [
            'is_active'           => 'status',
            'form_fields.*.label' => 'label',
        ];
    }
}
