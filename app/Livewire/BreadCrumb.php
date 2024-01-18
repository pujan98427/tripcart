<?php

namespace App\Livewire;

use Livewire\Component;

class BreadCrumb extends Component
{
    public $classes;
    public $breadcrumbs = [];

    public function mount($breadcrumbs): void
    {
        $this->breadcrumbs = $breadcrumbs;
    }

    public function render()
    {
        return view('livewire.bread-crumb');
    }
}
