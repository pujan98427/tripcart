<?php

namespace App\Livewire;

use Livewire\Component;

class SwitchToggle extends Component
{
    public $switchEnabled = false;
    public $component = '';
    public function mount($component): void
    {
        $this->switchEnabled = true;
        $this->component = $component;
    }
    public function toggleSwitch(): void
    {
        $this->switchEnabled = !$this->switchEnabled;
        if ($this->component == 'itinerary') {
            $this->dispatch('toggleSwitchUpdatedItinerary', $this->switchEnabled);
        } else {
            $this->dispatch('toggleSwitchUpdated', $this->switchEnabled);
        }
    }
    public function render()
    {
        return view('livewire.switch-toggle');
    }
}
