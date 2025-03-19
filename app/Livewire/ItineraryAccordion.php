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
    public $isItineraryInfoEnabled = false;
    public function mount($index, $total_itineraries, $title, $description, $day, $images, $images_count, $meals, $accommodation, $activeAccordion, $durationType, $tripType, $galleries, $itineraryInfos, $isItineraryInfoEnabled=false): void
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
        $this->isItineraryInfoEnabled = $isItineraryInfoEnabled;
        if (isset($itineraryInfos) && $itineraryInfos && $itineraryInfos->count() > 0) {
            $iconList = file_get_contents(public_path('icons/icons.json'));
            $icons = json_decode($iconList, true);
            $this->itineraryInfos = $itineraryInfos->map(function($info) use($icons) {
                // Setting the value to null if it's value is null
                if($info && !isset($info['value']) && !$info['value']){
                    return null;
                }
                // Setting the path and viewBox for the icon
                if ($info && 
                    array_key_exists('value', $info) &&
                    array_key_exists('icon', $info) &&
                    !empty($info['slug']) &&
                    (!empty($info['icon']) || $info['icon'] === "0") &&
                    !empty($info['value']) &&
                    $info['slug'] !== 'difficulty' 
                ) {
                    $info['path'] = $icons[$info['icon']]['path'];
                    $info['viewBox'] = $icons[$info['icon']]['viewBox'];
                }
                return $info;
            })->toArray();
            // Filtering the infos which don't have value
            $this->itineraryInfos = array_filter($this->itineraryInfos);
        }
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
