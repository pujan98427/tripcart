<?php

namespace App\Livewire;

use Livewire\Component;

class TripInfo extends Component
{
    public $tripInfos;

    public function mount($tripInfos): void
    {
        $this->tripInfos = $tripInfos->filter(function($info) {
            return $info['value'];
        })->toArray();
    }
    public function render()
    {
        return view('livewire.trip-info');
    }
}
