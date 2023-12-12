<?php

namespace App\Http\Requests\Trip;

use Illuminate\Foundation\Http\FormRequest;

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
            'duration_type' => ['required'],
            'duration_value' => ['required', 'integer'],
            'starting_date_time' => ['required', 'date'],
            'age_range' => ['nullable'],
            'has_cut_off' => ['boolean'],
            'cut_off_date_time' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'min:5'],
            'user_id' => ['required', 'exists:users'],
            'trip_destination_id' => ['required', 'integer'],
            'trip_activity_id' => ['required', 'integer'],
        ];
    }
}
