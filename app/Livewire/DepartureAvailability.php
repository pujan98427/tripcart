<?php

namespace App\Livewire;

use Livewire\Component;

class DepartureAvailability extends Component
{
    public $dates = [];
    public $selectedIndex = 0;

    public function mount($dates): void
    {
        $this->dates = $dates;
    }

    public function toggleHandler($index): void
    {
        foreach ($this->dates['selectors'] as $i => $item) {
            $this->dates['selectors'][$i]['current'] = false;
        }
        $this->dates['selectors'][$index]['current'] = true;
        $this->selectedIndex = $index;
    }

    public function render()
    {
        return view('livewire.departure-availability');
    }
}
