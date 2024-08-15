<?php

namespace App\Traits\Checkout;

trait CheckoutTraits
{
    /**
     * Calculates group discounts for a specific price category ID.
     *
     * @param int $id
     * @return void
     */
    public function calculateGroupDiscount(int $id): void
    {
        if ($this->hasGroupDiscount($this->dateWithPrice->prices, $id)) {
            $this->applyDiscountsFromDateWithPrice($id);
        } else {
            $this->applyDiscountsFromTrip($id);
        }
    }    

    /**
     * Calculates decreasing group discounts for a specific price category ID.
     *
     * @param int $id
     * @return void
     */
    public function calculateDecreasingGroupDiscount(int $id): void
    {
        if ($this->hasGroupDiscount($this->dateWithPrice->prices, $id)) {
            $this->applyDecreasingDiscountsFromDateWithPrice($id);
        } else {
            $this->applyDecreasingDiscountsFromTrip($id);
        }
    }

    /**
     * Calculates the subtotal and discount for travelers.
     *
     * @return void
     */
    private function generateSubtotalAndDiscount(): void
    {
        $this->travellerSubtotal = 0;
        $this->travellerDiscount = 0;

        foreach ($this->initialPriceForReference as $price) {
            $category = $price['category'];
            $crossedPrice = (int) $price['crossed_price'];
            $sellingPrice = (int) $price['selling_price'];
            $travellerCount = $this->travellerDetail[$category];

            // Accumulate subtotal and discount
            $this->travellerSubtotal += $travellerCount * $crossedPrice;
            $this->travellerDiscount += $this->calculateDiscount($crossedPrice, $sellingPrice, $travellerCount);
        }
    }

    /**
     * Calculates the discount based on crossed and selling prices.
     *
     * @param int $crossedPrice
     * @param int $sellingPrice
     * @param int $travellerCount
     * @return int
     */
    private function calculateDiscount(int $crossedPrice, int $sellingPrice, int $travellerCount): int
    {
        $discount = $crossedPrice > $sellingPrice ? $crossedPrice - $sellingPrice : 0;
        return $travellerCount * $discount;
    }

    /**
     * Checks if there is a group discount for the given price category.
     *
     * @param \Illuminate\Database\Eloquent\Collection $prices
     * @param int $id
     * @return bool
     */
    private function hasGroupDiscount($prices, int $id): bool
    {
        foreach ($prices as $price) {
            if ($price->trip_price_category_id === $id && $price->groupDiscounts->isNotEmpty()) {
                return true;
            }
        }
        return false;
    }

    /**
     * Updates the selling price for a given category in the initial price reference.
     *
     * @param int $id
     * @param float $price
     * @return void
     */
    private function updateInitialPriceForCategory(int $id, float $price): void
    {
        foreach ($this->initialPriceForReference as &$value) {
            if ($value['category'] === $id) {
                $value['selling_price'] = $price;
            }
        }
    }

    /**
     * Applies discounts to the initial prices based on the provided discounts and count.
     *
     * @param array $discounts
     * @param int $count
     * @param int $id
     * @return void
     */
    private function applyDiscounts(array $discounts, int $count, int $id): void
    {
        $isDiscountLastIndex = count($discounts) - 1;

        foreach ($discounts as $index => $discount) {
            // Check if discount is applicable
            if (($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) ||
                ($discount->min_person <= $count && $count <= $discount->max_person)
            ) {
                $this->updateInitialPriceForCategory($id, $discount->price);
            }
        }
    }

    /**
     * Applies discounts from date-specific prices.
     *
     * @param int $id
     * @return void
     */
    private function applyDiscountsFromDateWithPrice(int $id): void
    {
        foreach ($this->dateWithPrice->prices as $price) {
            if ($price->trip_price_category_id === $id) {
                $count = $this->travellerDetail[$id];
                $this->applyDiscounts($price->groupDiscounts->toArray(), $count, $id);
            }
        }
    }

    /**
     * Applies discounts from trip-specific prices and resets price if no discount applies.
     *
     * @param int $id
     * @return void
     */
    private function applyDiscountsFromTrip(int $id): void
    {
        foreach ($this->trip->prices as $tripPrice) {
            if ($tripPrice->has_group_discount && $tripPrice->trip_price_category_id === $id && $tripPrice->groupDiscounts->isNotEmpty()) {
                $count = $this->travellerDetail[$id];
                $this->applyDiscounts($tripPrice->groupDiscounts->toArray(), $count, $id);
            } else {
                $this->resetPriceForCategory($id, $tripPrice);
            }
        }
    }

    /**
     * Resets the selling price for a category based on trip price.
     *
     * @param int $id
     * @param $tripPrice
     * @return void
     */
    private function resetPriceForCategory(int $id, $tripPrice): void
    {
        foreach ($this->initialPriceForReference as $priceIndex => $value) {
            if ($tripPrice->selling_price === $this->dateWithPrice->prices[$priceIndex]->selling_price) {
                if ($value['category'] === $id) {
                    $this->initialPriceForReference[$priceIndex]['selling_price'] = $tripPrice->selling_price;
                }
            }
        }
    }    

    /**
     * Applies decreasing group discounts from date-specific prices.
     *
     * @param int $id
     * @return void
     */
    private function applyDecreasingDiscountsFromDateWithPrice(int $id): void
    {
        foreach ($this->dateWithPrice->prices as $price) {
            if ($price->trip_price_category_id === $id) {
                $count = $this->travellerDetail[$id];
                $this->applyDiscounts($price->groupDiscounts->toArray(), $count, $id);
            }
        }
    }

    /**
     * Applies decreasing group discounts from trip-specific prices.
     *
     * @param int $id
     * @return void
     */
    private function applyDecreasingDiscountsFromTrip(int $id): void
    {
        foreach ($this->trip->prices as $price) {
            if ($price->has_group_discount && $price->trip_price_category_id === $id) {
                $count = $this->travellerDetail[$id];
                $this->applyDiscounts($price->groupDiscounts->toArray(), $count, $id);
            }
        }
    }
}
