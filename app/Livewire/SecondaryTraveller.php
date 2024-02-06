<?php

namespace App\Livewire;

use Livewire\Component;

class SecondaryTraveller extends Component
{
    public $type;

    public function render()
    {
        return view('livewire.secondary-traveller');
    }
}
