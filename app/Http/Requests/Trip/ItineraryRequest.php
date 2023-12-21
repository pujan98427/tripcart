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
        $itineraries = $this->input('itineraries', []);

        $rules = [
            'itinerary_title' => 'required|string|max:255',
        ];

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
