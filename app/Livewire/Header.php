<?php

namespace App\Livewire;

use Livewire\Component;

class Header extends Component
{
    public $isOpen = false;

    public function toggleMenu()
    {
        $this->isOpen = !$this->isOpen;
    }

    public $navigations = [
        ['name' => 'Home', 'href' => '#'],
        ['name' => 'Destination', 'href' => '#'],
        ['name' => 'Activities', 'href' => '#'],
        ['name' => 'Trip Types', 'href' => '#'],
        ['name' => 'Contact', 'href' => '#'],
    ];
    public function render()
    {
        return view('livewire.header');
    }
}
