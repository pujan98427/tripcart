<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class TripInfoRequest extends FormRequest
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
            'infos.*.value' => ['nullable', 'string', 'max:255','min:3'],
            'infos.*.order' => ['nullable', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return [
            'infos.*.value' => 'value',
            'infos.*.order' => 'order',
        ];
    }
}
