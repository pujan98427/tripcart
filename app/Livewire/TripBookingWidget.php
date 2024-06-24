<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $pricing = [];
    public $currency = '';
    public $highlight = '';

    public function mount($pricing, $currency, $highlight): void
    {
        $this->pricing = $pricing;
        $this->currency = $currency;
        $this->highlight = $highlight;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
