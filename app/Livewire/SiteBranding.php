<?php

namespace App\Livewire;

use Livewire\Component;

class SiteBranding extends Component
{
    public $site_logo;
    public $site_logo_width;
    public $site_title;
    public $site_tagline;
    public $show_site_title = false;
    public $sticky_menu = false;
    public $show_site_tagline = false;
    public $centered= false;
    public $location;
    public $show_link_logo = false;
    public $link_logo_url = null;

    public function mount($site_logo, $site_logo_width, $site_title, $site_tagline,$sticky_menu=false, $show_site_title=false, $show_site_tagline=false, $centered=false, $show_link_logo=false, $link_logo_url=null): void
    {
        $this->site_logo = $site_logo;
        $this->site_logo_width = $site_logo_width;
        $this->site_title = $site_title;
        $this->site_tagline = $site_tagline;
        $this->show_site_title = $show_site_title;
        $this->sticky_menu = $sticky_menu;
        $this->show_site_tagline = $show_site_tagline;
        $this->centered = $centered;
        $this->location = agencyDomainURL();
        $this->show_link_logo = $show_link_logo;
        $this->link_logo_url = $link_logo_url;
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
