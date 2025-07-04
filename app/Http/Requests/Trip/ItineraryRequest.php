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
}
