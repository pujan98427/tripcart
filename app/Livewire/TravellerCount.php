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

//    public function subNum($type)
//    {
//        if($this->adultTraveller > 0){
//            $this->adultTraveller--;
//        }
//    }
//
//    public function addNum()
//    {
//        $this->adultTraveller++;
//    }
}
