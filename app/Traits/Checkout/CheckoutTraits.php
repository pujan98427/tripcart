<?php

namespace App\Traits\Checkout;

use App\Enums\GroupDiscountType;
use Illuminate\Support\Facades\Log;

trait CheckoutTraits
{
    /**
     * Generate subtotal and discount for travellers
     */
    private function generateSubtotalAndDiscount(): void
    {
        $this->travellerSubtotal = 0;
        $this->travellerDiscount = 0;
        foreach ($this->initialPriceForReference as $index => $price) {
            $category = $price['category'];
            $initialPrice = (int) $price['initial_selling_price'];
            $currentPrice = (int) $price['selling_price'];
            $travellerCount = $this->travellerDetail[$category];

            // Calculate subtotal
            $this->travellerSubtotal += $travellerCount * $initialPrice;

            // Calculate discount
            $discount = max(0, $initialPrice - $currentPrice);
            $this->travellerDiscount += $travellerCount * $discount;

            // Update initial price reference with subtotal and discount percentage
            $this->initialPriceForReference[$index]['subtotal'] = $travellerCount * $currentPrice;
            $this->initialPriceForReference[$index]['discount_percentage'] = $discount > 0
                ? ($discount / $initialPrice) * 100
                : 0;
        }
    }

    /**
     * Apply group discount based on different conditions
     *
     * @param  int  $categoryId
     * @param $prices
     * @param  null  $selectedGroupSize
     */
    private function applyGroupDiscount(int $categoryId, $prices, $selectedGroupSize = null): void
    {
        $count = $this->travellerDetail[$categoryId];

        foreach ($prices as $price) {
            if ($price->trip_price_category_id !== $categoryId || $price->groupDiscounts->where('is_active', 1)->isEmpty()) {
                continue;
            }

            if ($price->group_discount_type == GroupDiscountType::GROUP_SIZE_DISCOUNT->value) {
                $count = $selectedGroupSize ?? $this->travellerDetail[$categoryId];
            }

            $this->updateSellingPriceForCategory(
                $categoryId,
                $this->findApplicableGroupDiscount($price->groupDiscounts, $count)
            );
        }
    }

    /**
     * Find the applicable group discount based on traveller count
     *
     * @param mixed $groupDiscounts
     * @param int $count
     * @return float|null
     */
    private function findApplicableGroupDiscount($groupDiscounts, int $count): ?float
    {
        $applicableDiscount = null;

        foreach ($groupDiscounts as $index => $discount) {
            $minPerson = $discount->min_person;
            $maxPerson = $discount->max_person;

            // Check for specific discount tier
            if ($minPerson <= $count && ($count <= $maxPerson || $maxPerson === null)) {
                $applicableDiscount = $discount->price;
                break;
            }
        }
        return $applicableDiscount;
    }

    /**
     * Update selling price for a specific category
     *
     * @param int $categoryId
     * @param float|null $newPrice
     */
    private function updateSellingPriceForCategory(int $categoryId, ?float $newPrice): void
    {
        if ($newPrice === null) {
            return;
        }

        foreach ($this->initialPriceForReference as $index => $value) {
            if ($value['category'] === $categoryId) {
                $this->initialPriceForReference[$index]['selling_price'] = $newPrice;
            }
        }
    }

    /**
     * Calculate group discount for a specific category
     *
     * @param int $id
     */
    public function calculateGroupDiscount(int $id, $selectedGroupSize = null): void
    {
        $dateWithPrice = $this->dateWithPrice->prices->where('trip_price_category_id', $id);
        $tripWithPrice = $this->trip->prices->where('trip_price_category_id', $id);
        if (!is_null($this->trip_package_id)){
            $tripWithPrice = $tripWithPrice->where('trip_package_id', $this->trip_package_id);
            $dateWithPrice = $dateWithPrice->where('trip_package_id', $this->trip_package_id);
        }
        // Try date-specific discounts first
        $this->applyGroupDiscount(
            $id,
            $dateWithPrice,
            $selectedGroupSize
        );
        // Fallback to trip-level discounts if no date-specific discounts
        if ($this->isTripPriceGroupDiscountApplicable(
            $dateWithPrice->first(),
            $tripWithPrice->first()
        )) {
            $this->applyGroupDiscount(
                $id,
                $tripWithPrice,
                $selectedGroupSize
            );
        }
    }

    public function isTripPriceGroupDiscountApplicable($datePrice, $tripPrice): bool
    {
        if (($datePrice->groupDiscounts->count() == 0) && ($datePrice && isset($datePrice->selling_price) && $datePrice->selling_price == $tripPrice->selling_price)) {
            return true;
        }
        return false;
    }
}
