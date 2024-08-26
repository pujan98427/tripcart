<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $inquiryFormInfo = [];
    public $pricing = [];
    public $currency = '';
    public $highlight = '';
    public $index = 0;

    public $isChooseDateButtonEnabled = false;

    public function mount($pricing, $currency, $highlight, $inquiryFormInfo, $isChooseDateButtonEnabled, $index): void
    {
        $this->isChooseDateButtonEnabled = $isChooseDateButtonEnabled;
        $this->pricing                   = $pricing;
        $this->currency                  = $currency;
        $this->highlight                 = $highlight;
        $this->index                     = $index;
        $this->inquiryFormInfo                     = $inquiryFormInfo;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
