<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class GlobalInfoRequest extends FormRequest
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
            'infos.*.name' => ['required', 'string', 'max:255', 'min:2'],
            'infos.*.slug' => ['nullable', 'string', 'max:255', 'min:2'],
            'infos.*.icon' => ['nullable', 'string', 'max:255', 'min:2'],
            'infos.*.status' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'infos.*.name' => 'name',
            'infos.*.slug' => 'slug',
            'infos.*.icon' => 'icon',
            'infos.*.status' => 'status',
        ];
    }
}
