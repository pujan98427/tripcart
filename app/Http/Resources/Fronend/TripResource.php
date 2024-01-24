<?php

namespace App\Http\Resources\Fronend;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $title  = $this->name . '-' . $this->duration_value_day . ' ' . $this->duration_type;
        $pricing = $this->prices()->where('is_default', 1)->first();
        return [
            'title' => $title,
            'itineraries' => $this->itineraries->map(function ($item) {
                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'description' => $item->description ? json_decode($item->description, false, 512, JSON_THROW_ON_ERROR) : null,
                ];
            }),
            'starting_price' => $pricing ? $pricing->crossed_price : null,
            'discount_price' => $pricing ? $pricing->selling_price : null,
            'includeExcludes' => $this->include_excludes ?
                ['includes_title' => $this->include_excludes->includes_title, 'includes_list' => $this->include_excludes->includes_list, 'excludes_list' => $this->include_excludes->excludes_list, 'excludes_title' => $this->include_excludes->excludes_title]
                : null,
            'faqs' => $this->faqs,
            'map' => $this->map,
        ];
    }
}
