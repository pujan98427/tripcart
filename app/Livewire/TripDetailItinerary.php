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


    public function mount($itineraries, $tripItineraryTitle, $durationType, $galleries, $tripType): void
    {
        $this->itineraries        = $itineraries;
        $this->tripType        = $tripType;
        $this->tripItineraryTitle = $tripItineraryTitle;
        $this->durationType       = $durationType;
        $this->galleries          = $galleries;
    }


    public function render()
    {
        return view('livewire.trip-detail-itinerary');
    }
}
