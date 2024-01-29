<?php

namespace App\Http\Resources\Trip;

use App\Models\TripPriceCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;

class PriceResurce extends JsonResource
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
            'sellingPrice' => $this->selling_price ? (int)$this->selling_price : null,
            'sellingType' => $this->selling_type,
            'crossedPrice' => $this->crossed_price,
            'minPax' => $this->min_pax,
            'maxPax' => $this->max_pax,
            'groupDiscountEnabled' => $this->has_group_discount === 1,
            'discounts' => GroupDiscountResource::collection($this->groupDiscounts)
        ];
    }

    private function provisionPriceCategory(): string
    {
        return (TripPriceCategory::where('id', $this->trip_price_category_id)->first('slug'))->slug;
    }
}
