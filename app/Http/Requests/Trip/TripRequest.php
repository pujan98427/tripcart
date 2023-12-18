<?php

namespace App\Http\Requests\Trip;

use App\Enums\DurationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class TripRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:trips,slug'],
            'duration_type' => ['required', new Enum(DurationType::class)],
            'duration_value_day' => ['required', 'integer'],
            'duration_value_night' => ['nullable'],
            'starting_date_time' => ['nullable'],
            'age_range' => ['nullable'],
            'has_cut_off' => ['nullable', 'boolean'],
            'cut_off_date_time' => ['nullable', 'date'],//required_if
            'description' => ['nullable', 'string', 'min:5'],
            'is_active' => ['boolean'],
            'video_url' => ['nullable', 'string', 'url'],
            'activities' => ['required'],
            'images' => ['nullable'],
        ];
    }
}
