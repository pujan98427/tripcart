<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class StoreAgencyNavigationRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:55'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.name' => ['required', 'string', 'min:2', 'max:75'],
            'items.*.link' => ['required', 'string', 'min:1', 'max:145']
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'menu name',
            'items.*.name' => 'menu item name',
            'items.*.link' => 'menu item link'
        ];
    }
}
