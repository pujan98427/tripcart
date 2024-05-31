<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Navigation extends Component
{
    public $navigations=[];
    public $isDesktopOpen=false;

    public function mount($navigations){
        $this->navigations = $navigations;
    }

    public function render()
    {
        return view('livewire.header.navigation');
    }
}
