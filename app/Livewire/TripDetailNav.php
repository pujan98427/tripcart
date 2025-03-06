<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailNav extends Component
{
    public $currentSection;
    public $sticking = false;
    public $trip;
    public $tripDetailMenu = [
        [
            'name' => 'Overview',
            'id' => 'overview',
        ],
        [
            'name' => 'Itinerary',
            'id' => 'itinerary',
        ],
        [
            'name' => 'Cost',
            'id' => 'includeExclude',
        ],
        [
            'name' => 'Packages',
            'id' => 'packages',
        ],
        [
            'name' => 'Booking',
            'id' => 'availability',
        ],
        [
            'name' => 'Map',
            'id' => 'map',
        ],
        [
            'name' => 'Reviews',
            'id' => 'reviews',
        ],
        [
            'name' => 'FAQs',
            'id' => 'faq',
        ],
        [
            'name' => 'Other',
            'id' => 'other_infos',
        ],
    ];
    public $finalMenu = [];

    public function mount($trip): void
    {
        $this->trip = $trip;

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
