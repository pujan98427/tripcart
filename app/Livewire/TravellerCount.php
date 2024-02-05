<?php

namespace App\Livewire;

use Livewire\Component;

class TravellerCount extends Component
{
    public $adultTraveller = 0;
    public $childTraveller = 0;

    public $category = [];

    public function mount($category): void
    {
        $this->category = $category;
    }

    public function render()
    {
        return view('livewire.traveller-count');
    }
}
