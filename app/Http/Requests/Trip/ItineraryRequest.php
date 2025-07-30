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

        $rules = [];
        $rules['itinerary_title'] = 'required|string|max:255';
        $rules['altitude_chart_desc'] = 'nullable|string|max:255';

        foreach ($itineraries as $key => $itinerary) {
            $rules["itineraries.{$key}.id"]                       = 'nullable|numeric';
            $rules["itineraries.{$key}.day"]                      = 'nullable|string|max:255';
            $rules["itineraries.{$key}.title"]                    = 'nullable|string|max:255';
            $rules["itineraries.{$key}.description"]              = ['nullable'];
            $rules["itineraries.{$key}.accommodation"]            = 'nullable|string';
            $rules["itineraries.{$key}.meals"]                    = 'nullable|array';
            $rules["itineraries.{$key}.selectedImages"]           = 'nullable|array';
            $rules["itineraries.{$key}.info"]                     = 'nullable|array';
            $rules["itineraries.{$key}.altitude_chart"]           = 'nullable|array';
            $rules["itineraries.{$key}.altitude_chart.locations"] = 'nullable|array';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'itinerary_title.required' => 'Please enter the main itinerary title.',
            'itinerary_title.string' => 'The main itinerary title must be a string.',
            'itinerary_title.max' => 'The main itinerary title is too long. Please keep it under 255 characters.',
            'altitude_chart_desc.string' => 'The description must be a string.',
            'altitude_chart_desc.max' => 'The description is too long. Please keep it under 255 characters.',
            'itineraries.*.day.string' => 'The title must be a string.',
            'itineraries.*.day.max' => 'The title is too long. Please keep it under 255 characters.',
            'itineraries.*.title.string' => 'The itinerary title must be a string.',
            'itineraries.*.title.max' => 'The itinerary title is too long. Please keep it under 255 characters.',
            'itineraries.*.accommodation.string' => 'The itinerary accommodation must be a string.',
            'itineraries.*.meals.array' => 'The meals must be an array.',
            'itineraries.*.selectedImages.array' => 'The selected images must be an array.',
            'itineraries.*.info.array' => 'The info must be an array.',
            'itineraries.*.altitude_chart.array' => 'The altitude chart must be an array.',
            'itineraries.*.altitude_chart.locations.array' => 'The altitude chart locations must be an array.',
        ];
    }
}
