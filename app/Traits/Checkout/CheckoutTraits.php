<?php

namespace App\Traits\Checkout;

trait CheckoutTraits
{
    private function generateSubtotalAndDiscount(): void
    {
        $this->travellerSubtotal = 0;
        $this->travellerDiscount = 0;

        foreach ($this->initialPriceForReference as $price) {
            $this->updateSubtotal($price);
            $this->updateDiscount($price);
        }
    }

    private function updateSubtotal(array $price): void
    {
        $category = $price['category'];
        $crossedPrice = (int) $price['crossed_price'];
        $this->travellerSubtotal += $this->travellerDetail[$category] * $crossedPrice;
    }

    private function updateDiscount(array $price): void
    {
        $crossedPrice = (int) $price['crossed_price'];
        $sellingPrice = (int) $price['selling_price'];
        $discount = $crossedPrice > $sellingPrice ? $crossedPrice - $sellingPrice : 0;
        $this->travellerDiscount += $this->travellerDetail[$price['category']] * $discount;
    }

    public function calculateGroupDiscount(int $id): void
    {
        $hasDateGroupDiscount = $this->applyDateGroupDiscount($id);

        if (!$hasDateGroupDiscount) {
            $this->applyTripGroupDiscount($id);
        }
    }

    private function applyDateGroupDiscount(int $id): bool
    {
        $hasDateGroupDiscount = false;

        if ($this->dateWithPrice->prices->count() > 0) {
            foreach ($this->dateWithPrice->prices as $price) {
                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count = $this->travellerDetail[$id];
                    $hasDateGroupDiscount = true;

                    $this->updateSellingPriceWithDiscount($price->groupDiscounts, $count, $id);
                }
            }
        }

        return $hasDateGroupDiscount;
    }

    private function applyTripGroupDiscount(int $id): void
    {
        foreach ($this->trip->prices as $tripPrice) {
            if (!$tripPrice->has_group_discount) {
                continue;
            }

            if ($tripPrice->trip_price_category_id === $id && $tripPrice->groupDiscounts->count() > 0) {
                $count = $this->travellerDetail[$id];
                $this->updateSellingPriceWithDiscount($tripPrice->groupDiscounts, $count, $id, $tripPrice->selling_price);
            } else {
                $this->resetSellingPrice($id, $tripPrice->selling_price);
            }
        }
    }

    private function updateSellingPriceWithDiscount($discounts, int $count, int $id, $sellingPrice = null): void
    {
        $isDiscountLastIndex = $discounts->count() - 1;

        foreach ($discounts as $index => $discount) {
            if ($this->isApplicableDiscount($index, $isDiscountLastIndex, $discount, $count)) {
                $this->updatePriceReference($id, $discount->price, $sellingPrice);
            }
        }
    }

    private function isApplicableDiscount(int $index, int $isDiscountLastIndex, $discount, int $count): bool
    {
        return ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null)
            || ($discount->min_person <= $count && $count <= $discount->max_person);
    }

    private function updatePriceReference(int $id, float $newPrice, $sellingPrice = null): void
    {
        foreach ($this->initialPriceForReference as $index => $value) {
            if ($value['category'] === $id && ($sellingPrice === null || $this->dateWithPrice->prices[$index]->selling_price === $sellingPrice)) {
                $this->initialPriceForReference[$index]['selling_price'] = $newPrice;
            }
        }
    }

    private function resetSellingPrice(int $id, float $sellingPrice): void
    {
        foreach ($this->initialPriceForReference as $index => $value) {
            if ($value['category'] === $id) {
                $this->initialPriceForReference[$index]['selling_price'] = $sellingPrice;
            }
        }
    }

    public function calculateDecreasingGroupDiscount(int $id): void
    {
        $hasGroupDiscount = $this->applyDateGroupDiscountForDecreasing($id);

        if (!$hasGroupDiscount) {
            $this->applyTripGroupDiscountForDecreasing($id);
        }
    }

    private function applyDateGroupDiscountForDecreasing(int $id): bool
    {
        $hasGroupDiscount = false;

        if ($this->dateWithPrice->prices->count() > 0) {
            foreach ($this->dateWithPrice->prices as $price) {
                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count = $this->travellerDetail[$id];
                    $hasGroupDiscount = true;

                    $this->updateSellingPriceWithDiscount($price->groupDiscounts, $count, $id);
                }
            }
        }

        return $hasGroupDiscount;
    }

    private function applyTripGroupDiscountForDecreasing(int $id): void
    {
        foreach ($this->trip->prices as $price) {
            if (!$price->has_group_discount) {
                continue;
            }

            if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                $count = $this->travellerDetail[$id];
                $this->updateSellingPriceWithDiscount($price->groupDiscounts, $count, $id);
            }
        }
    }
}
