<?php

namespace App\Livewire\Footer;

use Livewire\Component;

class Followus extends Component
{
    public $social_icons;
    public $social_icon_urls;

    public function mount($social_icons, $social_icon_urls)
    {
        $this->social_icons = $social_icons;
        $this->social_icon_urls = $social_icon_urls;
    }

    public function render()
    {
        return view('livewire.footer.followus');
    }
}
