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

    public function mount($trip, $tourTabs = []): void
    {
        $this->trip = $trip;
        $this->tripDetailMenu = $tourTabs;
        // Filter out "Booking" if trip type is "single day"
        foreach ($this->tripDetailMenu as $menu) {
            if ($trip['tripType'] == 'single day' && $menu['id'] == 'availability') {
                continue; // Skip adding the "Booking" section
            }

            // Only add menu items that are enabled in the trip
            if ($trip[$menu['id']] == true) {
                array_push($this->finalMenu, $menu);
            }
        }
    }


    public function render()
    {
        return view('livewire.trip-detail-nav');
    }
}
