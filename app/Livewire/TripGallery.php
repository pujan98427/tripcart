<?php

namespace App\Livewire;

use Livewire\Component;

class TripGallery extends Component
{
    public $galleries;
    public $slide_galleries;

    public function mount($galleries, $slide_galleries): void
    {
        $this->galleries = $galleries;
        $this->slide_galleries = $slide_galleries;
    }
    public function render()
    {
        return view('livewire.trip-gallery');
    }

    public function toggleGallery()
    {
        $this->dispatch('slideshowgallery');
    }
}
