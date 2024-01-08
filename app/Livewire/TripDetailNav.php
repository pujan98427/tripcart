<?php

namespace App\Livewire;

use Livewire\Component;

class TripDetailNav extends Component
{
    public $currentSection;
    public $sticking = false;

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
            'name' => 'Availability',
            'id' => 'availability',
        ],
        [
            'name' => 'FAQs',
            'id' => 'faq',
        ],
        [
            'name' => 'Map',
            'id' => 'map',
        ],
        [
            'name' => 'Reviews',
            'id' => 'reviews',
        ],
    ];


    public function render()
    {
        return view('livewire.trip-detail-nav');
    }
}
