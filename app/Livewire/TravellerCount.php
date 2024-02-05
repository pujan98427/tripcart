<?php

namespace App\Livewire;

use Livewire\Component;

class TravellerCount extends Component
{
    public $adultTraveller = 0;
    public $childTraveller = 0;

    public function render()
    {
        return view('livewire.traveller-count');
    }
}
