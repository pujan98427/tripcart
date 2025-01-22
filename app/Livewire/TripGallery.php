<?php

namespace App\Livewire;

use Livewire\Component;

class TripGallery extends Component
{
    public $galleries;
    public $slide_galleries;
    public $counter;

    public function mount($galleries, $slide_galleries,$counter): void
    {
        $this->galleries = $galleries;
        $this->slide_galleries = $slide_galleries;
        $this->counter = $counter;
    }
    public function render()
    {
        if ($this->counter == 'default') {
            return view('livewire.trip-gallery');
        }
        return view('livewire.trip-gallery-'.$this->counter);
     
    }

    public function toggleGallery()
    {
        $this->dispatch('slideshowgallery');
    }
}
