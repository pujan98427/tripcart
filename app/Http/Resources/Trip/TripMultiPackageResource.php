<?php

namespace App\Http\Resources\Trip;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripMultiPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'general'         => [
                'name'       => $this->name,
                'label'      => $this->label,
                'is_default' => (bool) $this->is_default,
            ],
            'priceCategories' => $this->tripPrices->map(function ($price) {
                return [
                    'key'                       => $price->TripPriceCategory->slug,
                    'selling_price'             => (float) $price->selling_price,
                    'crossed_price'             => (float) $price->crossed_price,
                    'min_pax'                   => (int) $price->min_pax,
                    'max_pax'                   => $price->max_pax ? (int) $price->max_pax : null,
                    'is_selling_price_changed'  => (bool) $price->is_selling_price_changed,
                    'is_group_discount_enabled' => (bool) $price->is_group_discount_enabled,
                    'group_discounts'           => $price->group_discounts?->map(function ($discount) {
                        return [
                            'min_person' => (int) $discount->min_person,
                            'max_person' => $discount->max_person ? (int) $discount->max_person : null,
                            'price'      => (float) $discount->price,
                        ];
                    })->toArray() ?? [],
                ];
            })->toArray(),
            'details'         => [
                'gallery'     => $this->galleries->map(function ($image) {
                    return [
                        'id'        => $image->id,
                        'thumbnail' => $image->thumbnail_url,
                        'alt_text'  => $image->alt_text,
                    ];
                })->toArray(),
                'highlights'  => $this->highlights ? json_decode($this->highlights, false, 512,
                    JSON_THROW_ON_ERROR) : null,
                'description' => $this->description ? json_decode($this->description, false, 512,
                    JSON_THROW_ON_ERROR) : null,
            ],
        ];
    }
}
