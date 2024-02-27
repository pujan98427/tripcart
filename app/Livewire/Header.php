<?php

namespace App\Livewire;

use Livewire\Component;

class Header extends Component
{
    public $isOpen = false;
    public $navigations = [];

    public function mount($navigations): void
    {
        $this->navigations = $navigations;
    }

    public function toggleMenu()
    {
        $this->isOpen = !$this->isOpen;
        $this->dispatch('handleNavigation');
    }

    public function render()
    {
        return view('livewire.header');
    }
}
