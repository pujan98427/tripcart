<?php

namespace App\Livewire;

use Livewire\Component;

class Accordion extends Component
{
    public $isActive = false;
    public $question = '';
    public $activeAccordion = false;

    public function mount($isActive, $question): void
    {
        $this->isActive = $isActive;
        $this->question = $question;
        $this->activeAccordion = $isActive;
    }

    public function render()
    {
        return view('livewire.accordion');
    }
}
