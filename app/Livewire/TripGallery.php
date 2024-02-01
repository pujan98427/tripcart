<?php

namespace App\Livewire;

use Livewire\Component;

class TripGallery extends Component
{
    public $galleries;

    public function mount($galleries): void
    {
        $this->galleries = $galleries;
    }
    public function render()
    {
        return view('livewire.trip-gallery');
    }
}
