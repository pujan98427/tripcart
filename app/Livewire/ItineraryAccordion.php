<?php

namespace App\Livewire;

use Livewire\Component;

class ItineraryAccordion extends Component
{
    public $index = '';
    public $itinerary_index = '';
    public $total_itineraries = '';
    public $title = '';
    public $description = '';
    public $day = '';
    public $images = [];
    public $images_count = 0;
    public $meals = '';
    public $accommodation = '';
    public $activeAccordion = false;
    public $durationType = '';
    public $tripType = '';
    public $galleries = [];
    protected $listeners = ['toggleSwitchUpdatedItinerary' => 'updateExpandItinerary'];
    public $slide_images;
    public $itineraryInfos = [];
    public function mount($index, $total_itineraries, $title, $description, $day, $images, $images_count, $meals, $accommodation, $activeAccordion, $durationType, $tripType, $galleries, $itineraryInfos=[]): void
    {
        $this->index             = $index;
        $this->itinerary_index   = $index;
        $this->total_itineraries = $total_itineraries;
        $this->title             = $title;
        $this->description       = $description;
        $this->day               = $day;
        $this->images            = $images ? $images->slice(0,3) : [];
        $this->slide_images      = $images;
        $this->images_count      = $images_count;
        $this->meals             = $meals;
        $this->accommodation     = $accommodation;
        $this->activeAccordion   = $activeAccordion;
        $this->durationType      = $durationType;
        $this->tripType          = $tripType;
        $this->galleries         = $galleries;
        $this->itineraryInfos    = $itineraryInfos;
    }

    public function updateExpandItinerary($data): void
    {
        $this->activeAccordion = $data;
    }

    public function render()
    {
        return view('livewire.itinerary-accordion');
    }

    public function toggleGallery()
    {
        $this->dispatch('slideshowgallery');
    }
}
