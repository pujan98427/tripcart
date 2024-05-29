<?php

namespace App\Livewire;

use Livewire\Component;

class SiteBranding extends Component
{
    public $site_logo;
    public $location;

    public function mount($site_logo, $location = '/login'): void
    {
        $this->site_logo = $site_logo;
        $this->location = $location;
    }

    public function getLogoURLProperty(): string
    {
        return $this->site_logo;
    }

    public function getLogoWidthProperty(): int
    {
        return 246;
    }

    public function getLogoHeightProperty(): int
    {
        return 56;
    }

    public function render()
    {
        return view('livewire.site-branding');
    }
}
