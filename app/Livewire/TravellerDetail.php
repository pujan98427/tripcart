<?php

namespace App\Livewire;

use Livewire\Component;

class TravellerDetail extends Component
{
    public $adultTravellersCount;
    public $childTravellersCount;

    protected $listeners = ['adultVal'];

    public function render()
    {
        return view('livewire.traveller-detail');
    }

    public function adultVal($count)
    {
        $this->adultTravellersCount = $count;
    }
}
