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
            'title' => ['required', 'string', 'max:255'],
            'day' => ['nullable'],
            'meals' => ['nullable'],
            'duration' => ['nullable'],
            'accommodation' => ['nullable'],
            'description' => ['nullable', 'string', 'min:5'],
            'trip_id' => ['required', 'exists:trips,id'],
        ];
    }
}
