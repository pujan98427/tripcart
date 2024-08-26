<?php

namespace App\Services\Booking;

use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use Illuminate\Support\Collection;

class TotalVerificationService
{
    private int $total = 0;
    private int $discount = 0;

    public function __construct(
        public Collection $accounting,
        public Collection $datePrice,
        public Collection $tripPrice
    ) {}

    public function startProcess(): void
    {
        $this->accounting->each(function ($account) {
            $accountableType = $account['accountable_type'];
            $accountableId = $account['accountable_id'];

            if ($accountableType === ExtraServiceItem::class) {
                $this->handleExtraService($accountableId, $account['quantity']);
            } elseif ($accountableType === TripPriceCategory::class) {
                $this->handleTripPriceCategory($accountableId, $account['quantity']);
            }
        });
    }

    public function get(): array
    {
        return [$this->total, $this->discount];
    }

    private function handleExtraService(int $id, int $quantity): void
    {
        $item = ExtraServiceItem::find($id);
        if ($item) {
            $this->total += $item->price * $quantity;
        }
    }

    private function handleTripPriceCategory(int $id, int $quantity): void
    {
        $datePrice = $this->datePrice->firstWhere('trip_price_category_id', $id);
        $tripPrice = $this->tripPrice->firstWhere('trip_price_category_id', $id);

        if (!$datePrice || !$tripPrice) {
            return;
        }

        if ($datePrice->has_group_discount) {
            $this->applyGroupDiscount($datePrice, $tripPrice, $quantity);
        } else {
            $this->applyStandardPricing($datePrice, $tripPrice, $quantity);
        }
    }

    private function applyGroupDiscount($datePrice, $tripPrice, int $quantity): void
    {
        $groupDiscounts = $datePrice->groupDiscounts;
        if ($tripPrice->selling_price === $datePrice->selling_price) {
            if ($groupDiscounts->isNotEmpty()) {
                $this->applyDiscounts($groupDiscounts, $quantity, $tripPrice->crossed_price);
            } else {
                $this->applyStandardPricing($datePrice, $tripPrice, $quantity);
            }
        } else {
            $this->applyStandardPricing($datePrice, $tripPrice, $quantity);
        }
    }

    private function applyDiscounts($discounts, int $quantity, int $crossedPrice): void
    {
        foreach ($discounts as $index => $discount) {
            $isLastDiscount = $discounts->count() === $index + 1;

            if ($this->isDiscountApplicable($discount, $quantity, $isLastDiscount)) {
                $this->total += $discount->price * $quantity;
                $this->discount += ($crossedPrice - $discount->price) * $quantity;
            }
        }
    }

    private function isDiscountApplicable($discount, int $quantity, bool $isLastDiscount): bool
    {
        return ($quantity >= $discount->min_person &&
            ($discount->max_person === null || $quantity <= $discount->max_person)) ||
            ($isLastDiscount && $quantity >= $discount->min_person && $discount->max_person !== null);
    }

    private function applyStandardPricing($datePrice, $tripPrice, int $quantity): void
    {
        $this->total += $datePrice->selling_price * $quantity;
        $this->discount += ($datePrice->crossed_price - $datePrice->selling_price) * $quantity;
    }
}
