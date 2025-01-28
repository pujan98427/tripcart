<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class TravellerCount extends Component
{
    public $travellerCount = 0;
    public $isFirstCategory = false;

    public $category = [];

    public $prices = [];

    public $tripPrices = [];

    public $groupDiscounts = [];
    public $currency = '';
    public $showCategory = false;
    public $loopIndex = 0;
    public $oldData = [];
    public $showGroupDiscountsMessage = false;
    /**
     * @var false|mixed
     */

    public function mount(
        $category,
        $prices,
        $tripPrices,
        $currency,
        $showCategory,
        $isFirstCategory,
        $loopIndex,
        $oldData,
        $showGroupDiscount,
    ): void {
        $this->category     = $category;
        $this->prices       = $prices;
        $this->tripPrices   = $tripPrices;
        $this->currency     = $currency;
        $this->showCategory = $showCategory;
        $this->showGroupDiscountsMessage = $showGroupDiscount;
        if ($oldData && array_key_exists($loopIndex,
                $oldData['category']) && $oldData['category'][$loopIndex]['quantity']) {
            $this->oldData = $oldData['category'][$loopIndex]['quantity'];
        } else {
            $this->oldData = 0;
        }
        $this->obtainGroupDiscounts();
        $this->isFirstCategory = $isFirstCategory;
        $this->updateTravelerCountComponent($category['label']);
    }

    public function obtainGroupDiscounts(): void
    {
        $this->prices->each(function ($datePrice) {
            if ($datePrice->trip_price_category_id === $this->category->id) {
                $this->tripPrices->each(function ($tripPrice) use ($datePrice) {
                    if ($tripPrice->trip_price_category_id === $this->category->id) {
//                        apply trip date groups discounts if available
                        if ($datePrice->groupDiscounts->count()) {
                            $this->groupDiscounts = $datePrice->groupDiscounts;
                        } else{
//                            otherwise apply trip groups discounts if available and the selling price is the same
                            if ($tripPrice->groupDiscounts->count() && ($tripPrice->selling_price == $datePrice->selling_price)) {
                                $this->groupDiscounts = $tripPrice->groupDiscounts;
                            }
                        }
                    }
                });
            }
        });
    }

    public function render()
    {
        return view('livewire.traveller-count');
    }

    #[On('update-traveller-count-component')]
    public function updateTravelerCountComponent($category, string $type = 'add'): void
    {
        if ($category == $this->category['label']) {
            if ($type === 'add') {
                $this->travellerCount += 1;
                $this->dispatch('update-traveller-specified-count', $this->category['label']);
                return;
            }

            if ($this->travellerCount > 0) {
                $this->travellerCount -= 1;
                $this->dispatch('update-traveller-specified-count', $this->category['label'], 'sub');
            }
        }
    }
}
