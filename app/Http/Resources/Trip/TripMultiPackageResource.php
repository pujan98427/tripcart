<?php

namespace App\Http\Resources\Trip;

use App\Models\TripPriceCategory;
use App\Services\GalleryService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TripMultiPackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     * @throws \JsonException
     */
    public function toArray(Request $request): array
    {
        // Get all price categories for the agency
        $allPriceCategories = TripPriceCategory::where('agency_id', userAgency('id'))->get();

        // Create a map of existing prices by category slug
        $pricesByCategory = $this->tripPrices()
            ->with('TripPriceCategory')->get()
            ->keyBy(function($price) {
            return $price->TripPriceCategory->slug;
        });

        return [
            'general' => [
                'slug'       => $this->slug,
                'name'       => $this->name,
                'label'      => $this->label,
                'is_default' => (bool) $this->is_default,
            ],
            'priceCategories' => $allPriceCategories->map(function ($category) use ($pricesByCategory) {
                // Get existing price data if available
                $existingPrice = $pricesByCategory->get($category->slug);

                return [
                    'key'                       => $category->slug,
                    'selling_price'             => $existingPrice ? (float) $existingPrice->selling_price : null,
                    'crossed_price'             => $existingPrice && $existingPrice->crossed_price !== null ? (float) $existingPrice->crossed_price : null,
                    'min_pax'                   => $existingPrice && $existingPrice->min_pax ? (int) $existingPrice->min_pax : null,
                    'max_pax'                   => $existingPrice && $existingPrice->max_pax ? (int) $existingPrice->max_pax : null,
                    'is_selling_price_changed'  => $existingPrice && $existingPrice->is_selling_price_changed,
                    'is_group_discount_enabled' => $existingPrice && $existingPrice->has_group_discount,
                    'group_discounts'           => $existingPrice && $existingPrice->groupDiscounts ?
                        $existingPrice->groupDiscounts->map(function ($discount) {
                            return [
                                'min_person' => (int) $discount->min_person,
                                'max_person' => $discount->max_person ? (int) $discount->max_person : null,
                                'price'      => (float) $discount->price,
                            ];
                        })->toArray() : [],
                ];
            })->toArray(),
            'details' => [
                'gallery'              => $this->galleries->map(function ($gallery) {
                    return [
                        'id'        => $gallery->id,
                        'thumbnail' => GalleryService::getFullStorageImagePath($gallery->full_path),
                        'alt_text'  => $gallery->alt_text,
                    ];
                })->toArray(),
                'highlights'           => $this->highlights ? json_decode($this->highlights, false, 512,
                    JSON_THROW_ON_ERROR) : null,
                'description'          => $this->description ? json_decode($this->description, false, 512,
                    JSON_THROW_ON_ERROR) : null,
                'confirm_while_delete' => true,
            ],
        ];
    }
}
