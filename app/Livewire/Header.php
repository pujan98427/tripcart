<?php

namespace App\Livewire;

use Livewire\Component;

class Header extends Component
{
    public $mobileMenuOpen = false;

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
