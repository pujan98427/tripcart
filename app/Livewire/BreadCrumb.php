<?php

namespace App\Livewire;

use Livewire\Component;

class BreadCrumb extends Component
{
    public $classes;
    public $breadcrumbs = [];
    public $breadcrumb_settings = [];

    public function mount($breadcrumbs, $breadcrumb_settings): void
    {
        $this->breadcrumbs = $breadcrumbs;
        $this->breadcrumb_settings = $breadcrumb_settings;
    }

    public function render()
    {
        return view('livewire.bread-crumb');
    }
}
