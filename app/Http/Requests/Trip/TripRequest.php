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
            'duration_type' => ['required', new Enum(DurationType::class)],
            'duration_value' => ['required', 'integer'],
            'starting_date_time' => ['required', 'date'],
            'age_range' => ['nullable'],
            'has_cut_off' => ['boolean'],
            'cut_off_date_time' => ['nullable', 'date'],//required_if
            'description' => ['nullable', 'string', 'min:5'],
            'is_active' => ['boolean'],
            'trip_destination_id' => ['required', 'integer', 'exists:trip_destinations,id'],
            'trip_activity_id' => ['required', 'integer', 'exists:trip_activities,id'],
        ];
    }
}
