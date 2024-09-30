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
        foreach ($this->tripDetailMenu as $key => $menu) {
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
