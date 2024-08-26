<?php

namespace App\Livewire\Footer;

use Livewire\Component;

class Affiliations extends Component
{
    public $affiliations;
    public $imageSize;

    public function mount($affiliations, $imageSize)
    {
        $this->affiliations = $affiliations;
        $this->imageSize = $imageSize;
    }

    public function render()
    {
        return view('livewire.footer.affiliations');
    }
}
