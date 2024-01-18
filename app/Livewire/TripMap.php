<?php

namespace App\Livewire;

use Livewire\Component;

class TripMap extends Component
{
    public $map = [];

    public function mount($map): void
    {
        $this->map = $map;
    }

    public function render()
    {
        return view('livewire.trip-map');
    }
}
