<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $pricing = [];
    public $currency = '';
    public $highlight = '';

    public $isChooseDateButtonEnabled = false;

    public function mount($pricing, $currency, $highlight, $isChooseDateButtonEnabled): void
    {
        $this->isChooseDateButtonEnabled = $isChooseDateButtonEnabled;
        $this->pricing = $pricing;
        $this->currency = $currency;
        $this->highlight = $highlight;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
