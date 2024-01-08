<?php

namespace App\Livewire;

use Livewire\Component;

class BreadCrumb extends Component
{
    public $classes;

    public function render()
    {
        return view('livewire.bread-crumb');
    }
}
