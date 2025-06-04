<?php

namespace App\Livewire\Header;

use Livewire\Component;

class MobileNavigation extends Component
{
    public $mobileNavigations=[];
    public $siteLogo;
    public $siteLogoWidth;
    public $siteTitle;
    public $siteTagline;
    public $showSiteTitle = false;
    public $showSiteTagline = false;
    public $contactEmail;
    public $contactPhone;
    public $buttonLabel;
    public $buttonUrl;
    public $socialIcons;
    public $socialIconUrls;
    public $linkWhatsapp;
    public $showLinkLogo;
    public $linkLogoUrl;

    public function mount($mobileNavigations , $siteLogo , $siteLogoWidth , $siteTitle , $siteTagline , $showSiteTitle , $showSiteTagline , $contactEmail , $contactPhone , $buttonLabel , $buttonUrl, $socialIcons, $socialIconUrls, $linkWhatsapp, $showLinkLogo, $linkLogoUrl){
        $this->mobileNavigations = $mobileNavigations;
        $this->siteLogo = $siteLogo;
        $this->siteLogoWidth = $siteLogoWidth;
        $this->siteTitle = $siteTitle;
        $this->siteTagline = $siteTagline;
        $this->showSiteTitle = $showSiteTitle;
        $this->showSiteTagline = $showSiteTagline;
        $this->contactEmail = $contactEmail;
        $this->contactPhone = $contactPhone;
        $this->buttonLabel = $buttonLabel;
        $this->buttonUrl = $buttonUrl;
        $this->socialIcons = $socialIcons;
        $this->socialIconUrls = $socialIconUrls;
        $this->linkWhatsapp = $linkWhatsapp;
        $this->showLinkLogo = $showLinkLogo;
        $this->linkLogoUrl = $linkLogoUrl;
    }


    public function render()
    {
        return view('livewire.header.mobile-navigation');
    }
}
