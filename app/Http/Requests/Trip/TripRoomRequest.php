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
            'tripRooms.*.price' => ['required', 'numeric'],
            'published_on' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'tripRooms.*.price.required' => 'Price is required',
            'tripRooms.*.price.numeric'  => 'Please enter a valid price',
        ];
    }
}
