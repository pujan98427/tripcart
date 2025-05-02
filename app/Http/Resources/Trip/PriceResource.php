<?php

namespace App\Http\Resources\Trip;

use App\Enums\GroupDiscountType;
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
            $isGroupRangeDiscountEnabled = $this->group_discount_type == GroupDiscountType::GROUP_RANGE_DISCOUNT->value && $this->has_group_discount === 1;
            $isGroupSizeDiscountEnabled  = $this->group_discount_type == GroupDiscountType::GROUP_SIZE_DISCOUNT->value && $this->has_group_discount === 1;

            return [
                'name'                 => $this->provisionPriceCategory()->label,
                'for'                  => $this->provisionPriceCategory()->slug,
                'tripPackageId'        => $this->trip_package_id,
                'sellingPrice'         => $this->selling_price ?? null,
                'sellingType'          => $this->selling_type,
                'crossedPrice'         => $this->crossed_price,
                'minPax'               => $this->min_pax == 0 ? null : $this->min_pax,
                'maxPax'               => $this->max_pax,
                'groupDiscountType'    => $this->group_discount_type,
                'groupDiscountEnabled' => $this->has_group_discount === 1,
                'discounts'            => $isGroupRangeDiscountEnabled ? GroupDiscountResource::collection($this->groupDiscounts) : [],
                'groupSizeDiscounts'   => $isGroupSizeDiscountEnabled ? GroupSizeDiscountResource::collection($this->groupDiscounts) : [],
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
