<?php

namespace App\Http\Requests\Trip;

use App\Enums\DurationType;
use App\Rules\CheckBase64ImageMimeInGallery;
use App\Rules\CheckBase64ImageSize;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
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
            'type' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique("trips")
                ->where("agency_id", userAgency("id"))
                ->where("initial_factory", 0)
                ->ignore($this->trip,'slug')],
            'duration_type' => ['nullable', new Enum(DurationType::class)],
            'duration_value_day' => ['nullable', 'integer'],
            'hours' => ['nullable', 'integer'],
            'minutes' => ['nullable', 'integer'],
            'starting_date_time' => ['nullable'],
            'age_range' => ['nullable'],
            'description' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'is_published' => ['required'],
            'video_url' => ['nullable', 'string', 'url'],
            'activities' => ['nullable'],
            'destinations' => ['nullable'],
            'images' => ['nullable'],
            'tour_label' => ['nullable', 'string'],
            'published_on' => ['nullable', 'date'],
            'custom_category' => ['nullable'],
            'altitude_chart_desc' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'slug' => 'link',
        ];
    }
}
