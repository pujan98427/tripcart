<?php

namespace App\Livewire;

use Livewire\Component;

class CounterComponent extends Component
{
    public $travellerCount;
    public $title;

    public function mount($title)
    {
        $this->travellerCount = 0;
        $this->title = $title;
    }

    public function render()
    {
        return view('livewire.counter-component');
    }

    public function addNum(): void
    {
        $this->travellerCount++;
        $this->dispatch('update-traveller-count');
        $this->dispatch('update-traveller-count-component', $this->title);
    }

    public function subNum(): void
    {
        if ($this->travellerCount > 0) {
            $this->travellerCount--;
            $this->dispatch('update-traveller-count', type: 'sub');
            $this->dispatch('update-traveller-count-component', $this->title, 'sub');
        }
    }
}
