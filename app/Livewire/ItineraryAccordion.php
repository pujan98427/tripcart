<?php

namespace App\Livewire;

use Livewire\Component;

class ItineraryAccordion extends Component
{
    public $index = '';
    public $total_itineraries = '';
    public $title = '';
    public $description = '';
    public $day = '';
    public $images = '';
    public $meals = '';
    public $accommodation = '';
    public $activeAccordion = false;

    public function mount($index, $total_itineraries, $title, $description, $day, $images, $meals, $accommodation, $activeAccordion): void
    {
        $this->index = $index;
        $this->total_itineraries = $total_itineraries;
        $this->title = $title;
        $this->description = $description;
        $this->day = $day;
        $this->images = $images;
        $this->meals = $meals;
        $this->accommodation = $accommodation;
        $this->activeAccordion = $activeAccordion;
    }
    protected $listeners = ['toggleSwitchUpdatedItinerary' => 'updateExpandItinerary'];
    public function updateExpandItinerary($data): void
    {
        $this->activeAccordion = $data;
    }
    public function render()
    {
        return view('livewire.itinerary-accordion');
    }
}
