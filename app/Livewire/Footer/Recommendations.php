<?php

namespace App\Livewire\Footer;

use Livewire\Component;

class Recommendations extends Component
{
    public $recommendations;
    public $imageSize;

    public function mount($recommendations, $imageSize)
    {
        $this->recommendations = $recommendations;
        $this->imageSize = $imageSize;
    }

    public function render()
    {
        return view('livewire.footer.recommendations');
    }
}
