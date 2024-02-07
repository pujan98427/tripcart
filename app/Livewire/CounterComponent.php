<?php

namespace App\Livewire;

use Livewire\Component;

class CounterComponent extends Component
{
    public $travellerCount;

    public function mount()
    {
        $this->travellerCount = 0;
    }

    public function render()
    {
        return view('livewire.counter-component');
    }

    public function addNum(): void
    {
        $this->travellerCount++;
        $this->dispatch('update-traveller-count');
    }

    public function subNum(): void
    {
        if ($this->travellerCount > 0) {
            $this->travellerCount--;
            $this->dispatch('update-traveller-count', type: 'sub');
        }
    }
}
