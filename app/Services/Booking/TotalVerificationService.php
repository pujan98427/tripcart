<?php

namespace App\Services\Booking;

use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
use Illuminate\Support\Collection;

class TotalVerificationService
{
    public int $total = 0;

    public int $discount = 0;

    public function __construct(
        public Collection $accounting,
        public Collection $datePrice,
        public Collection $tripPrice
    ) {
    }

    public function startProcess(): void
    {
        $this->accounting->each(function ($account) {
            if ($account['accountable_type'] === ExtraServiceItem::class) {
                $this->extraServiceVerification($account);
            }

            if ($account['accountable_type'] === TripPriceCategory::class) {
                $this->tripPriceVerificationService($account);
            }

            if ($account['accountable_type'] === TripRoomSetting::class) {
                $this->roomPriceVerification($account);
            }
        });
    }

    public function get(): array
    {
        return [$this->total, $this->discount];
    }

    private function extraServiceVerification(array $extraService): void
    {
        $item = $extraService['accountable_type']::where('id', $extraService['accountable_id'])->first('price');

        $this->total += $item->price * (int) $extraService['quantity'];
    }

    private function roomPriceVerification(array $tripRoom): void
    {
        $item = $tripRoom['accountable_type']::where('id', $tripRoom['accountable_id'])->first('price');

        $this->total += $item->price * (int) $tripRoom['quantity'];
    }

//    private function tripPriceVerificationService(array $travelers): void
//    {
//        $filteredDatePrice = $this->datePrice
//            ->filter(fn ($price) => $price->trip_price_category_id === $travelers['accountable_id'])
//            ->first();
//
//        $filteredTripPrice = $this->tripPrice
//            ->filter(fn ($price) => $price->trip_price_category_id === $travelers['accountable_id'])
//            ->first();
//
//        if (!$filteredDatePrice->has_group_discount) {
//            if ($filteredDatePrice->selling_price === $filteredTripPrice->selling_price) {
//                if ($filteredTripPrice->groupDiscounts->count()) {
//                    foreach ($filteredTripPrice->groupDiscounts as $index=>$discount) {
//
//                        if ($travelers['quantity'] >= $discount->min_person && ($travelers['quantity'] <= $discount->max_person || $discount->max_person === null)) {
//                            $this->total += (int) $discount->price * $travelers['quantity'];
//                            $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
//                            $this->discount += $discountAmount * $travelers['quantity'];
//                            break;
//                        }
//                    }
//                    return;
//                }
//            } else {
//                $this->total += (int) $filteredDatePrice->selling_price * $travelers['quantity'];
//                $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;
//                $this->discount += $discountAmount * $travelers['quantity'];
//                return;
//            }
//        }
//
//        if ($filteredDatePrice->groupDiscounts->count()) {
//            foreach ($filteredDatePrice->groupDiscounts as $index=>$discount) {
//                if ($travelers['quantity'] >= $discount->min_person && ($travelers['quantity'] <= $discount->max_person || $discount->max_person === null)) {
//                    $this->total += (int) $discount->price * $travelers['quantity'];
//                    $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
//                    $this->discount += $discountAmount * $travelers['quantity'];
//                    break;
//                }
//            }
//            return;
//        }
//        $this->total += (int) $filteredDatePrice->selling_price * $travelers['quantity'];
//        $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;
//        $this->discount += $discountAmount * $travelers['quantity'];
//    }

    private function tripPriceVerificationService(array $travelers): void
    {
        $filteredDatePrice = $this->datePrice
            ->firstWhere('trip_price_category_id', $travelers['accountable_id']);

        $filteredTripPrice = $this->tripPrice
            ->firstWhere('trip_price_category_id', $travelers['accountable_id']);

        $groupDiscounts = $filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->groupDiscounts : $filteredTripPrice->groupDiscounts;
        // $sellingPrice   = (int) ($filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->selling_price : $filteredTripPrice->selling_price);
        $sellingPrice   = (int) ($filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->selling_price : ($filteredDatePrice->selling_price ?? $filteredTripPrice->selling_price));

        foreach ($groupDiscounts as $discount) {
            if ($travelers['quantity'] >= $discount->min_person && ($travelers['quantity'] <= $discount->max_person || $discount->max_person === null)) {
                $this->total += (int) $discount->price * $travelers['quantity'];
                $this->discount += ($sellingPrice - (int) $discount->price) * $travelers['quantity'];
                return;
            }
        }

        $this->total += $sellingPrice * $travelers['quantity'];
    }
}
