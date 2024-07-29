<?php

namespace App\Livewire;

use App\Models\UserPageBlock;
use Livewire\Component;


class CheckoutHeader extends Component
{
    public $siteLogo = null;
    public $siteLogoWidth = 120;
    public $siteTitle = 'TravelSass';
    public $siteTagline = 'Awesome Travels';
    public $showSiteTitle = false;
    public $showSiteTagline = false;
    public $siteFavicon = '/images/travelLogo.svg';
    public $siteTitleFont='26px';
    public $siteTaglineFont='14px';
    public $componentIndex;

    public function mount()
    {
        $agency = agency();
        //query to get userpageblock where user id is of auth user and blocklayout is of header
        $userPageBlock = UserPageBlock::query()
            ->where('agency_id', $agency->id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%header%');
            })
            ->first();
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        if ($layout_settings) {
            $this->siteLogo = $layout_settings && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value?$layout_settings[0]->options->image->value->path:null;
            $this->siteLogoWidth = $layout_settings && $layout_settings[1]->value?$layout_settings[1]->value:'120';
            $this->siteTitle = $layout_settings && $layout_settings[2]->value?$layout_settings[2]->value:null;
            $this->siteTagline = $layout_settings && $layout_settings[3]->value?$layout_settings[3]->value:null;
            $this->showSiteTitle = $layout_settings && $layout_settings[4]->value?$layout_settings[4]->value:false;
            $this->showSiteTagline = $layout_settings && $layout_settings[5]->value?$layout_settings[5]->value:false;
            $this->siteFavicon = $layout_settings && $layout_settings[6]->options && $layout_settings[6]->options->image && $layout_settings[6]->options->image->value?$layout_settings[6]->options->image->value->path:'/images/travelLogo.svg';
        }
        if ($style_settings) {
            $this->siteTitleFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_title_font->value.'px':'26px';
            $this->siteTaglineFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_tagline_font->value.'px':'14px';
        }
        $this->componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock? $userPageBlock->id:'104812')));
    }
    public function render()
    {
        return view('livewire.checkout-header');
    }
}
