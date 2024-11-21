<?php

namespace App\Traits\Checkout;

trait CheckoutTraits
{
    private function generateSubtotalAndDiscount(): void
    {
        $this->travellerSubtotal = 0;
        $this->travellerDiscount = 0;
        foreach ($this->initialPriceForReference as $index => $price) {
            $this->travellerSubtotal                                       += $this->travellerDetail[$price['category']] * (int) $price['initial_selling_price'];
            $discount                                                      = (int) $price['initial_selling_price'] > (int) $price['selling_price'] ? (int) $price['initial_selling_price'] - (int) $price['selling_price'] : 0;
            $this->travellerDiscount                                       += $this->travellerDetail[$price['category']] * $discount;
            $this->initialPriceForReference[$index]['subtotal']            = $this->travellerDetail[$price['category']] * (int) $price['selling_price'];
            $this->initialPriceForReference[$index]['discount_percentage'] = $discount > 0 ? ($discount / (int) $price['initial_selling_price']) * 100 : 0;
        }
    }

    public function calculateGroupDiscount(int $id): void
    {
        $hasDateGroupDiscount = false;

        if ($this->dateWithPrice->prices->count() > 0) {
            foreach ($this->dateWithPrice->prices as $price) {
                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count                = $this->travellerDetail[$id];
                    $hasDateGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else {
                            if ($discount->min_person <= $count && $count <= $discount->max_person) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($value['category'] === $id) {
                                        $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        if (!$hasDateGroupDiscount) {
            foreach ($this->trip->prices as $tripPrice) {
                if (!$tripPrice->has_group_discount) {
                    continue;
                }

                if ($tripPrice->trip_price_category_id === $id && $tripPrice->groupDiscounts->count() > 0) {
                    $count               = $this->travellerDetail[$id];
                    $isDiscountLastIndex = $tripPrice->groupDiscounts->count() - 1;
                    foreach ($tripPrice->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($tripPrice->selling_price === $this->dateWithPrice->prices[$index]->selling_price) {
                                    if ($value['category'] === $id) {
                                        $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                    }
                                }
                            }
                        } else {
                            if ($discount->min_person <= $count && $count <= $discount->max_person) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($tripPrice->selling_price === $this->dateWithPrice->prices[$index]->selling_price) {
                                        if ($value['category'] === $id) {
                                            $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                        }
                                    }
                                }
                            }
                        }
                    }
                } else {
                    foreach ($this->initialPriceForReference as $price_index => $value) {
                        if ($tripPrice->selling_price === $this->dateWithPrice->prices[$price_index]->selling_price) {
                            if ($value['category'] === $id) {
                                $this->initialPriceForReference[$price_index]['selling_price'] = $tripPrice->selling_price;
                            }
                        }
                    }
                }
            }
        }
    }

    public function calculateDecreasingGroupDiscount(int $id): void
    {
        $hasGroupDiscount = false;

        if ($this->dateWithPrice->prices->count() > 0) {
            foreach ($this->dateWithPrice->prices as $price) {
                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count            = $this->travellerDetail[$id];
                    $hasGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else {
                            if ($discount->min_person <= $count && $count <= $discount->max_person) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($value['category'] === $id) {
                                        $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        if (!$hasGroupDiscount) {
            foreach ($this->trip->prices as $price) {
                if (!$price->has_group_discount) {
                    continue;
                }

                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count            = $this->travellerDetail[$id];
                    $hasGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else {
                            if ($discount->min_person <= $count && $count <= $discount->max_person) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($value['category'] === $id) {
                                        $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
