<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;

class TripDetailItinerary extends Component
{
    public $itineraries = [];
    public $tripItineraryTitle = '';
    public $expandItinerary = false;


    public function mount($itineraries, $tripItineraryTitle): void
    {
        $this->itineraries = $itineraries;
        $this->tripItineraryTitle = $tripItineraryTitle;
    }


    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
