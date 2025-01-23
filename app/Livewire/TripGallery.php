<?php

namespace App\Livewire;

use Livewire\Component;

class TripGallery extends Component
{
    public $galleries;
    public $slide_galleries;
    public $counter;

    public function mount($galleries, $slide_galleries, $counter): void
    {
        $this->galleries = $galleries;
        $this->slide_galleries = $slide_galleries;

        // Extract the last part of the counter value if passed as a layout string
        $this->counter = $this->extractCounter($counter);
    }

    public function render()
    {
        // Dynamically render the corresponding view based on the $counter value
        return view("livewire.trip-gallery-{$this->counter}", [
            'galleries' => $this->galleries,
            'slide_galleries' => $this->slide_galleries,
        ]);
    }

    private function extractCounter($trip_gallery_layout)
    {
        // Extract the last part of the layout string after the last hyphen
        $parts = explode('-', $trip_gallery_layout);

        // Return the last part or fallback to 'default'
        return end($parts) ?: 'default';
    }

    public function toggleGallery()
    {
        $this->dispatch('slideshowgallery');
    }
}
