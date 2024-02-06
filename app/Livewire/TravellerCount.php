<?php

namespace App\Livewire;

use Livewire\Component;

class TravellerCount extends Component
{
    public $adultTraveller = 0;
    public $childTraveller = 0;

    public $category = [];

    public $prices = [];

    public $groupDiscounts = [];

    public function mount($category, $prices): void
    {
        $this->category = $category;
        $this->prices = $prices;
        $this->obtainGroupDiscounts();
    }

    public function obtainGroupDiscounts(): void
    {
        $this->prices->each(function ($price) {
            if ($price->trip_price_category_id === $this->category->id) {
                $this->groupDiscounts = $price->groupDiscounts;
            }
        });
    }

    public function render()
    {
        return view('livewire.traveller-count');
    }
}
