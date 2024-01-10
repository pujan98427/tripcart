<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailItinerary extends Component
{
    public $expandItinerary = false;

    protected $listeners = ['toggleSwitchUpdated' => 'updateExpandItinerary'];

    public function updateExpandItinerary($data): void
    {
        $this->expandItinerary = $data;
    }

    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
