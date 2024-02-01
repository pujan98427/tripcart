<?php

namespace App\Livewire;

use Livewire\Component;

class TripInfo extends Component
{
    public $tripInfos;

    public function mount($tripInfos): void
    {
        $this->tripInfos = $tripInfos;
    }
    public function render()
    {
        return view('livewire.trip-info');
    }
}
