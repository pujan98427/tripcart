<?php

namespace App\Livewire;

use Livewire\Component;

class TripFaqs extends Component
{
    public $faqs = [];
    public $expandItinerary = false;


    public function mount($faqs): void
    {
        $this->faqs = $faqs;
    }

    public function render()
    {
        return view('livewire.trip-faqs');
    }
}
