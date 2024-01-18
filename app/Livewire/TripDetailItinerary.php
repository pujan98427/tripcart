<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailItinerary extends Component
{
    public $itineraries = [];
    public $tripItineraryTitle = '';
    public $expandItinerary = false;

    protected $listeners = ['toggleSwitchUpdated' => 'updateExpandItinerary'];

    public function mount($itineraries, $tripItineraryTitle): void
    {
        $this->itineraries = $itineraries;
        $this->tripItineraryTitle = $tripItineraryTitle;
    }

    public function updateExpandItinerary($data): void
    {
        $this->expandItinerary = $data;
    }

    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
