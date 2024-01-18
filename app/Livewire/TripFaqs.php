<?php

namespace App\Livewire;

use Livewire\Component;

class TripFaqs extends Component
{
    public $faqs = [];
    public $expandItinerary = false;

    protected $listeners = ['toggleSwitchUpdated' => 'updateExpandItinerary'];

    public function mount($faqs): void
    {
        $this->faqs = $faqs;
    }

    public function updateExpandItinerary($data): void
    {
        $this->expandItinerary = $data;
    }

    public function render()
    {
        return view('livewire.trip-faqs');
    }
}
