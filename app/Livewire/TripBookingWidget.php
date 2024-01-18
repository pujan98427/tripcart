<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $pricing = [];

    public function mount($pricing): void
    {
        $this->pricing = $pricing;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
