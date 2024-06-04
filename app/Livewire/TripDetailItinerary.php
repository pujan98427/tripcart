<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;

class TripDetailItinerary extends Component
{
    public $itineraries = [];
    public $tripItineraryTitle = '';
    public $durationType = '';
    public $expandItinerary = false;


    public function mount($itineraries, $tripItineraryTitle, $durationType): void
    {
        $this->itineraries = $itineraries;
        $this->tripItineraryTitle = $tripItineraryTitle;
        $this->durationType = $durationType;
    }


    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
