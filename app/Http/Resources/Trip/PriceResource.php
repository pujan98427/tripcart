<?php

namespace App\Http\Resources\Trip;

use App\Models\TripPriceCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PriceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // To get only active price categories data
        if ($this->provisionPriceCategory()->status) {
            return [
                'name'                 => $this->provisionPriceCategory()->label,
                'for'                  => $this->provisionPriceCategory()->slug,
                'sellingPrice'         => $this->selling_price ?? null,
                'sellingType'          => $this->selling_type,
                'crossedPrice'         => $this->crossed_price,
                'minPax'               => $this->min_pax,
                'maxPax'               => $this->max_pax,
                'groupDiscountType'    => $this->group_discount_type ?? "group_range_discount",
                'groupDiscountEnabled' => $this->has_group_discount === 1,
                'discounts' => GroupDiscountResource::collection($this->groupDiscounts)
                    ->additional(['groupDiscountType' =>  "group_range_discount"])
            ];
        } else {
            return [];
        }
    }

    private function provisionPriceCategory(): object
    {
        return (TripPriceCategory::select(['id', 'user_id', 'label', 'slug', 'status', 'agency_id'])->where('agency_id',
            userAgency('id'))->where('id', $this->trip_price_category_id)->first());
    }
}
