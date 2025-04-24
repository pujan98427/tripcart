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
    public $altitudeChart = [];
    public $chartdesc = '';
    public $isItineraryInfoEnabled = false;
    public function mount($itineraries, $tripItineraryTitle, $durationType, $galleries, $tripType, $agency, $altitudeChart=[], $isItineraryInfoEnabled=false, $chartdesc=''): void
    {
        $this->itineraries        = $itineraries;
        $this->tripType           = $tripType;
        $this->tripItineraryTitle = $tripItineraryTitle;
        $this->durationType       = $durationType;
        $this->galleries          = $galleries;
        $this->itinerary_toggle   = $agency->agencyValues()->where("key", "itinerary_toggle")->first()->value ?? 0;
        $this->expandItinerary   = $this->itinerary_toggle == 1 ? true : false; 
        $this->altitudeChart      = $altitudeChart;
        $this->isItineraryInfoEnabled = $isItineraryInfoEnabled;
        $this->chartdesc = $chartdesc;
    }


    /**
     * Check if any of the itineraries have required fields to show the button.
     *
     * @return bool
     */
    public function shouldShowItineraryButton(): bool
    {
        foreach ($this->itineraries as $itinerary) {
            if (!empty($itinerary['description']) || 
                ($itinerary['images_count']) > 0 || 
                 !empty($itinerary['accommodation']) || !($itinerary['meals']->isEmpty()) )  {
                return true; // Return true as soon as one valid entry is found
            }
        }

        return false; // Return false if none of the itineraries have required fields
    }
    public function render()
    {
        return view('livewire.trip-detail-itinerary', [
            'shouldShowItineraryButton' => $this->shouldShowItineraryButton(),
        ]);
    }
}
