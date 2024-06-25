<?php

namespace App\Livewire\Footer;

use Livewire\Component;

class Navigation extends Component
{
    public $navigation_title='Default';
    public $navigations=[];

    public function mount($navigation_title, $navigations){
        $this->navigation_title = $navigation_title;
        $this->navigations = $navigations;
    }

    public function render()
    {
        return view('livewire.footer-navigation');
    }
}
