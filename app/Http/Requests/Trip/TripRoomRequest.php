<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class TripRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            '*.price' => ['required', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            '*.price.required' => 'Price is required',
            '*.price.numeric'  => 'Please enter a valid price',
        ];
    }
}
