<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Navigation extends Component
{
    public $navigations=[];
    public $layout;

    public function mount($navigations, $layout){
        $this->navigations = $navigations;
        $this->layout = $layout;
    }

    public function render()
    {
        return view('livewire.header.navigation');
    }
}
