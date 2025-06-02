<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailNav extends Component
{
    public $currentSection;
    public $sticking = false;
    public $trip;
    public $tripDetailMenu = [];
    public $finalMenu = [];
    public $customTourTabs = [];
    public $main_trip_nav = false;
    public $sub_trip_nav = false;

    public function mount($trip, $tourTabs = [], $customTourTabs = [], $main_trip_nav = false, $sub_trip_nav = false): void
    {
        $this->trip = $trip;
        $this->tripDetailMenu = $tourTabs;
        $this->main_trip_nav = $main_trip_nav;
        $this->sub_trip_nav = $sub_trip_nav;
        // Filter out "Booking" if trip type is "single day"
        foreach ($this->tripDetailMenu as $menu) {
            if ($trip['tripType'] == 'single day' && $menu['id'] == 'availability') {
                continue; // Skip adding the "Booking" section
            }

            // Only add menu items that are enabled in the trip
            if (array_key_exists($menu['id'], $trip) && $trip[$menu['id']] == true) {
                array_push($this->finalMenu, $menu);
            }
            //check if menu id is in custom tour tabs
            if ($customTourTabs && array_key_exists($menu['id'], $customTourTabs)) {
                array_push($this->finalMenu, $menu);
            }
        }
    }

    public function render()
    {
        return view('livewire.trip-detail-nav');
    }
}
