<?php

namespace App\Livewire;

use Livewire\Component;

class Accordion extends Component
{
    public $isActive = false;
    public $activeAccordion = false;

    public function mount($isActive): void
    {
        $this->isActive = $isActive;
        $this->activeAccordion = $isActive;
    }

    public function render()
    {
        return view('livewire.accordion');
    }
}
