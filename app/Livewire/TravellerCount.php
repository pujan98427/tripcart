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

    public function mount(
        $category,
        $prices,
        $tripPrices,
        $currency,
        $showCategory,
        $isFirstCategory,
        $loopIndex,
        $oldData
    ): void {
        $this->category     = $category;
        $this->prices       = $prices;
        $this->tripPrices   = $tripPrices;
        $this->currency     = $currency;
        $this->showCategory = $showCategory;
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
        $this->prices->each(function ($price) {
            if ($price->trip_price_category_id === $this->category->id) {
                $this->tripPrices->each(function ($tripPrice) use ($price) {
                    if ($tripPrice->trip_price_category_id === $this->category->id) {
                        if ($tripPrice->selling_price != $price->selling_price) {
                            $this->groupDiscounts = $price->groupDiscounts;
                        } else {
                            if ($tripPrice->has_group_discount) {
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
