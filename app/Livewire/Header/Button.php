<?php

namespace App\Livewire\Header;

use Livewire\Component;

class Button extends Component
{
    public $button_label;
    public $button_url;
    public $radius = false;
    public $mobile_button = false;

    public function mount($button_label, $button_url, $radius = false, $mobile_button = false)
    {
        $this->button_label = $button_label;
        $this->button_url = $button_url;
        $this->radius = $radius;
        $this->mobile_button = $mobile_button;
    }
    
    public function render()
    {
        return view('livewire.header.button');
    }
}
