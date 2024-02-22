<?php

namespace App\Livewire;

use Livewire\Component;

class Header extends Component
{
    public $isOpen = false;
    public $navigations = [
        [
            'name' => 'Home',
            'items' => [
                'Product 1',
                'Product 2' => [
                    'Sub-Product 1',
                    'Sub-Product 2' => [
                        'Sub-Sub-Product 2',
                        'Sub-Sub-Product 2',
                        'Sub-Sub-Product 3',
                    ],
                    'Sub-Product 3',
                ],
                'Product 3'
            ],
        ],
        ['name' => 'Destination', 'href' => '#'],
        [
            'name' => 'Activities',
            'items' => ['Service 1', 'Service 2', 'Service 3'],
        ],
        ['name' => 'Trip Types', 'href' => '#'],
        ['name' => 'Contact', 'href' => '#'],
    ];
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
