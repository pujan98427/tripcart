<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RatingReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'username' => $this->username,
            'rating' => $this->rating,
            'title' => $this->title,
            'description' => $this->description,
            'disable_review' => $this->disable_review,
            'user_avatar' => $this->user_avatar,
            'review_time' => $this->review_time->format('Y-m-d H:i:s'),
            'review_time_formatted' => $this->review_time->format('M d, Y'),
            'selectedTours' => $this->trips->pluck('slug'),
            'images' => $this->whenLoaded('images', function() {
                return $this->images->map(function($image) {
                    return [
                        'id' => $image->id,
                        'image_path' => $image->image_path
                    ];
                });
            }),
            'trips' => $this->whenLoaded('trips', function() {
                return $this->trips->map(function($trip) {
                    return [
                        'id' => $trip->id,
                        'name' => $trip->name,
                        'slug' => $trip->slug
                    ];
                });
            })
        ];
    }
} 