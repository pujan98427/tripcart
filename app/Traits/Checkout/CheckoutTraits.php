<?php

namespace App\Traits\Checkout;

trait CheckoutTraits
{
    private function generateSubtotalAndDiscount(): void
    {
        $this->travellerSubtotal = 0;
        $this->travellerDiscount = 0;
        foreach ($this->initialPriceForReference as $price) {

            $this->travellerSubtotal += $this->travellerDetail[$price['category']] * (int)$price['crossed_price'];

            $discount = (int)$price['crossed_price'] > (int)$price['selling_price'] ? (int)$price['crossed_price'] - (int)$price['selling_price'] : 0;
            $this->travellerDiscount += $this->travellerDetail[$price['category']] * $discount;
        }
    }

    public function calculateGroupDiscount(int $id): void
    {
        $hasDateGroupDiscount = false;

        if ($this->dateWithPrice->prices->count() > 0) {
            foreach ($this->dateWithPrice->prices as $price) {
                if ($price->trip_price_category_id === $id && $price->groupDiscounts->count() > 0) {
                    $count = $this->travellerDetail[$id];
                    $hasDateGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else if ($discount->min_person <= $count && $count <= $discount->max_person) {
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

        if (!$hasDateGroupDiscount) {
            foreach ($this->trip->prices as $tripPrice) {
                if (!$tripPrice->has_group_discount) {
                    continue;
                }

                if ($tripPrice->trip_price_category_id === $id && $tripPrice->groupDiscounts->count() > 0) {
                    $count = $this->travellerDetail[$id];
                        $isDiscountLastIndex = $tripPrice->groupDiscounts->count() - 1;
                        foreach ($tripPrice->groupDiscounts as $index => $discount) {
                            if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($tripPrice->selling_price === $this->dateWithPrice->prices[$index]->selling_price) {
                                        if ($value['category'] === $id) {
                                            $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                        }
                                    }else{
                                        $this->initialPriceForReference[$index]['selling_price'] =  $this->dateWithPrice->prices[$index]->selling_price;
                                    }
                                }
                            } else if ($discount->min_person <= $count && $count <= $discount->max_person) {
                                foreach ($this->initialPriceForReference as $index => $value) {
                                    if ($tripPrice->selling_price === $this->dateWithPrice->prices[$index]->selling_price) {
                                        if ($value['category'] === $id) {
                                            $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                        }
                                    }else{
                                        $this->initialPriceForReference[$index]['selling_price'] =  $this->dateWithPrice->prices[$index]->selling_price;
                                    }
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
                    $count = $this->travellerDetail[$id];
                    $hasGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else if ($discount->min_person <= $count && $count <= $discount->max_person) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $price->selling_price;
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
                    $count = $this->travellerDetail[$id];
                    $hasGroupDiscount = true;

                    $isDiscountLastIndex = $price->groupDiscounts->count() - 1;
                    foreach ($price->groupDiscounts as $index => $discount) {
                        if ($isDiscountLastIndex === $index && $discount->min_person <= $count && $discount->max_person === null) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else if ($discount->min_person <= $count && $count <= $discount->max_person) {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $discount->price;
                                }
                            }
                        } else {
                            foreach ($this->initialPriceForReference as $index => $value) {
                                if ($value['category'] === $id) {
                                    $this->initialPriceForReference[$index]['selling_price'] = $price->selling_price;
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
