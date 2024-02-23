<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $pricing = [];
    public $currency = '';

    public function mount($pricing, $currency): void
    {
        $this->pricing = $pricing;
        $this->currency = $currency;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
