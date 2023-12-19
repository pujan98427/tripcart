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
       /* return [
            'trip_id' => ['nullable', 'exists:trips,id'],
            'itineraries.*.title' => ['required', 'string', 'max:255'],
            'itineraries.*.day' => ['nullable', 'numeric'],
            'itineraries.*.meals' => ['nullable', 'array'],
            'itineraries.*.meals.*' => ['exists:meals,id'],
            'itineraries.*.duration' => ['nullable', 'numeric'],
            'itineraries.*.accommodation' => ['nullable', 'string'],
            'itineraries.*.description' => ['nullable', 'string', 'min:5'],
        ];*/

        $itineraries = $this->input('itineraries', []);

        $rules = [];

        foreach ($itineraries as $key => $itinerary) {
            $rules["itineraries.{$key}.day"] = 'required|string|max:255';
            $rules["itineraries.{$key}.title"] = 'required|string|max:255';
            $rules["itineraries.{$key}.description"] = 'required|string|min:5';
            $rules["itineraries.{$key}.accommodation"] = 'required|string';
            $rules["itineraries.{$key}.meals"] = 'nullable|array';
        }

        return $rules;
    }
}
