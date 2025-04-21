<?php

namespace App\Http\Resources\Trip;

use App\Models\CustomTourCategory;
use App\Services\GalleryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripSingleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $customCategories = CustomTourCategory::userAgency()->with(['subCategories' => function ($query) {
            $query->whereHas('trips', function ($query) {
                $query->where('trip_id', $this->id);
            })->orderBy('order');
        }])->get();
        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'slug' => $this->slug,
            'focus_keywords' => $this->focus_keywords,
            'duration_value_day' => $this->duration_value_day??'',
            'hours' => $this->hours??'',
            'minutes' => $this->minutes??'',
            'duration_type' => $this->duration_type,
            'age_range' => $this->age_range ?? [10, 70],
            'difficulty_level' => [
                'id' => $this->difficulty_level_id,
                'slug' => $this->difficultyLevel?->slug,
                'label' => $this->difficultyLevel?->title
            ],
            'destinations' => $this->destinations ? $this->destinations->pluck('name')->toArray() : [],
            'activities' => $this->activities->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'label' => $activity->name,
                ];
            }),
            'video_url' => $this->video_url ?? null,
            'description' => $this->description ? json_decode(
                $this->description,
                false,
                512,
                JSON_THROW_ON_ERROR
            ) : null,
            'excerpt' => $this->excerpt,
            'tour_label' => $this->tour_label,
            'itinerary_title' => $this->itinerary_title ?? 'Itinerary',
            'is_active' => $this->is_active,
            'is_published' => $this->is_published,
            'is_sticky' => $this->is_sticky,
            'altitude_chart_desc' => $this->altitude_chart_desc,
            'other_info' => $this->other_info ? json_decode($this->other_info, false, 512, JSON_THROW_ON_ERROR) : null,
            'selectedImages' => $this->galleries ? $this->galleries()->get()->map(
                (function ($image) {
                    return [
                        'id' => $image->id,
                        'alt_text' => $image->alt_text,
                        'caption' => $image->caption,
                        'width' => $image->width,
                        'height' => $image->height,
                        'path' => GalleryService::getFullStorageImagePath($image->full_path),
                        'thumbnail' => $image->thumbnail ? asset($image->thumbnail) : GalleryService::getFullStorageImagePath($image->full_path),
                    ];
                })
            ) : null,
            'bufferTime' => $this->bufferTimeGenerator(),
            'deposit_type' => $this->deposit_type,
            'deposit_value' => $this->deposit_value,
            'is_deposit_amount_enabled' => $this->is_deposit_amount_enabled,
            'published_on' => $this->published_on ? Carbon::parse($this->published_on)->format('d M, Y') : null,
            'custom_category' => $customCategories? $customCategories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'title' => $category->title,
                    'subCategories' => $category->subCategories->map(function ($subCategory) {
                        return [
                            'id' => $subCategory->id,
                            'title' => $subCategory->title,
                        ];
                    }),
                ];
            }) : [],
        ];
    }

    private function bufferTimeGenerator(): array
    {
        $bufferTimeDecoded = json_decode($this->buffer_time);

        if (!$bufferTimeDecoded) {
            return [
                'time' => null,
                'duration' => 'day'
            ];
        }

        return [
            'time' => property_exists($bufferTimeDecoded, 'time',) ? $bufferTimeDecoded->time : null,
            'duration' => property_exists($bufferTimeDecoded, 'duration') ? $bufferTimeDecoded->duration : 'day',
        ];
    }
}
