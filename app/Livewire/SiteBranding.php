<?php

namespace App\Livewire;

use Livewire\Component;

class SiteBranding extends Component
{
    public $main;
    public $location;

    public function mount($main = false, $location = '/login'): void
    {
        $this->main = $main;
        $this->location = $location;
    }

    public function getLogoURLProperty(): string
    {
        return $this->main ? '/images/TravelSassLogoMain.svg' : '/images/TravelSassLogo.svg';
    }

    public function getLogoWidthProperty(): int
    {
        return $this->main ? 246 : 175;
    }

    public function getLogoHeightProperty(): int
    {
        return $this->main ? 56 : 40;
    }

    public function render()
    {
        return view('livewire.site-branding');
    }
}
