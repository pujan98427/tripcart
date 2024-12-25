<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailItinerary extends Component
{
    public $itineraries = [];
    public $tripItineraryTitle = '';
    public $durationType = '';
    public $tripType = '';
    public $expandItinerary = false;
    public $galleries = [];
    public $itinerary_toggle = 0;


    public function mount($itineraries, $tripItineraryTitle, $durationType, $galleries, $tripType, $agency): void
    {
        $this->itineraries        = $itineraries;
        $this->tripType           = $tripType;
        $this->tripItineraryTitle = $tripItineraryTitle;
        $this->durationType       = $durationType;
        $this->galleries          = $galleries;
        $this->itinerary_toggle   = $agency->agencyValues()->where("key", "itinerary_toggle")->first()->value ?? 0;
        $this->expandItinerary   = $this->itinerary_toggle == 1 ? true : false; 
    }


    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
