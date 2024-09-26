<?php

namespace App\Livewire;

use Livewire\Component;

class TripReview extends Component
{
    public $tripadvisor_reviews = null;
    public $google_reviews = null;
    public $trustpilot_reviews = null;

    public function mount($tripadvisor_reviews, $google_reviews, $trustpilot_reviews)
    {
        $this->tripadvisor_reviews = $tripadvisor_reviews;
        $this->google_reviews = $google_reviews;
        $this->trustpilot_reviews = $trustpilot_reviews;
    }

    public function render()
    {
        return view('livewire.trip-review');
    }
}
