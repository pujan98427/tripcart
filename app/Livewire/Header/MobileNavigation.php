<?php

namespace App\Livewire\Header;

use Livewire\Component;

class MobileNavigation extends Component
{
    public $mobileNavigations=[];

    public function mount($mobileNavigations){
        $this->mobileNavigations = $mobileNavigations;
    }


    public function render()
    {
        return view('livewire.header.mobile-navigation');
    }
}
