<?php

namespace App\Http\Resources\Trip;

use App\Models\TripPriceCategory;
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
        return [
            'for' => $this->provisionPriceCategory(),
            'crossedPrice' => $this->crossed_price,
            'sellingPrice' => (int)$this->selling_price,
            'sellingType' => $this->selling_type,
            'isSellingPriceChanged' => $this->has_group_discount,
            'discounts' => count($this->groupDiscounts) ? GroupDiscountResource::collection($this->groupDiscounts) : []
        ];
    }

    private function provisionPriceCategory(): string
    {
        return (TripPriceCategory::where('id', $this->trip_price_category_id)->first('slug'))->slug;
    }
}
