<?php

namespace App\Livewire;

use Livewire\Component;

class Accordion extends Component
{
    public $title = '';
    public $description = '';
    public $activeAccordion = false;

    public function mount($title, $description, $activeAccordion): void
    {
        $this->title = $title;
        $this->description = $description;
        $this->activeAccordion = $activeAccordion;
    }
    protected $listeners = ['toggleSwitchUpdated' => 'updateExpandItinerary'];
    public function updateExpandItinerary($data): void
    {
        $this->activeAccordion = $data;
    }
    public function render()
    {
        return view('livewire.accordion');
    }
}
