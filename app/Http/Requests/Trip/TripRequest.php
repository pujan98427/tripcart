<?php

namespace App\Http\Requests\Trip;

use App\Enums\DurationType;
use App\Rules\CheckBase64ImageMimeInGallery;
use App\Rules\CheckBase64ImageSize;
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
            'slug' => ['required', 'string', 'max:255', 'unique:trips,id'],
            'duration_type' => ['nullable', new Enum(DurationType::class)],
            'duration_value_day' => ['nullable', 'integer'],
            'starting_date_time' => ['nullable'],
            'age_range' => ['nullable'],
            'description' => ['nullable', 'string', 'min:5'],
            'is_active' => ['boolean'],
            'video_url' => ['nullable', 'string', 'url'],
            'activities' => ['nullable'],
            'images' => ['nullable', new CheckBase64ImageSize(2 * 1024 * 1024), new CheckBase64ImageMimeInGallery()],
        ];
    }
}
