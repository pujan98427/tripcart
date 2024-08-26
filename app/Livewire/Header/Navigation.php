<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Navigation extends Component
{
    public $navigations=[];
    public $layout;
    public $sticky_menu = false;

    public function mount($navigations, $layout,$sticky_menu=false){
        $this->navigations = $navigations;
        $this->layout = $layout;
        $this->sticky_menu = $sticky_menu;
    }

    public function render()
    {
        return view('livewire.header.navigation');
    }
}
