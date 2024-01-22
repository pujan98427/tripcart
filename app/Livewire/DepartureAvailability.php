<?php

namespace App\Livewire;

use Livewire\Component;

class DepartureAvailability extends Component
{
    public $navigations = [];

    public function mount($navigations): void
    {
        $this->navigations = $navigations;
    }

    public function toggleHandler($index): void
    {
        foreach ($this->navigations as $i => $item) {
            $this->navigations[$i]['current'] = false;
        }
        $this->navigations[$index]['current'] = true;
    }

    public function render()
    {
        return view('livewire.departure-availability');
    }
}
