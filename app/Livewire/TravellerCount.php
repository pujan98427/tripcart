<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;

class TravellerCount extends Component
{
    public $travellerCount = 0;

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
    #[On('update-traveller-count-component')]
    public function updateTravelerCountComponent($category, string $type = 'add'): void
    {
        if ($category == $this->category['label']) {
            if ($type === 'add') {
                $this->travellerCount += 1;
                $this->dispatch('update-traveller-specified-count', $this->travellerCount, $this->category['label']);
                return;
            }

            if ($this->travellerCount > 0) {
                $this->travellerCount -= 1;
                $this->dispatch('update-traveller-specified-count', $this->travellerCount, $this->category['label']);
            }
        }
    }
}
