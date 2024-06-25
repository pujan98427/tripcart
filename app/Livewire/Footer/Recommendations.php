<?php

namespace App\Livewire\Footer;

use Livewire\Component;

class Recommendations extends Component
{
    public $recommendations;
    public $imageSize;
    public $classes=null;

    public function mount($recommendations, $imageSize,$classes=null)
    {
        $this->recommendations = $recommendations;
        $this->imageSize = $imageSize;
        $this->classes = $classes;
    }

    public function render()
    {
        return view('livewire.footer.recommendations');
    }
}
