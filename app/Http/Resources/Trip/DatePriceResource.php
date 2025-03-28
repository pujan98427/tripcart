<?php

namespace App\Http\Resources\Trip;

use App\Enums\GroupDiscountType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DatePriceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isGroupRangeDiscountEnabled = $this->group_discount_type == GroupDiscountType::GROUP_RANGE_DISCOUNT->value && count($this->groupDiscounts);
        $isGroupSizeDiscountEnabled  = $this->group_discount_type == GroupDiscountType::GROUP_SIZE_DISCOUNT->value && count($this->groupDiscounts);

        return [
            'for'                   => $this->priceCategory?->slug,
            'name'                  => $this->priceCategory?->label,
            'tripPackageId'         => $this->trip_package_id,
            'tripPackageSlug'       => $this->tripPackage?->slug,
            'crossedPrice'          => $this->crossed_price,
            'sellingPrice'          => $this->selling_price,
            'sellingType'           => $this->selling_type,
            'groupDiscountType'     => $this->group_discount_type,
            'isSellingPriceChanged' => count($this->groupDiscounts) > 0,
            'discounts'             => $isGroupRangeDiscountEnabled ? GroupDiscountResource::collection($this->groupDiscounts) : [],
            'groupSizeDiscounts'    => $isGroupSizeDiscountEnabled ? GroupSizeDiscountResource::collection($this->groupDiscounts) : []
        ];
    }
}
