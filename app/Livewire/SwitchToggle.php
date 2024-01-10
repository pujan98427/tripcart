<?php

namespace App\Livewire;

use Livewire\Component;

class SwitchToggle extends Component
{
    public $switchEnabled = false;

    public function toggleSwitch(): void
    {
        $this->switchEnabled = !$this->switchEnabled;
        $this->dispatch('toggleSwitchUpdated', $this->switchEnabled);
    }

    public function render()
    {
        return view('livewire.switch-toggle');
    }
}
