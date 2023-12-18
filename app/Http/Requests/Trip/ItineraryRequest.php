<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

class ItineraryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trip_id' => ['nullable', 'exists:trips,id'],
            'itineraries' => ['required', 'array'],
            'itineraries.*.title' => ['required', 'string', 'max:255'],
            'itineraries.*.day' => ['nullable', 'numeric'],
            'itineraries.*.meals' => ['nullable', 'array'],
            'itineraries.*.meals.*' => ['exists:meals,id'],
            'itineraries.*.duration' => ['nullable', 'numeric'],
            'itineraries.*.accommodation' => ['nullable', 'string'],
            'itineraries.*.description' => ['nullable', 'string', 'min:5'],
        ];
    }
}
