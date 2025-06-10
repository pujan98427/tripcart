<?php

namespace App\Livewire;

use App\CacheService\HeaderCacheService;
use App\Models\AgencyNavigation;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\Services\Navigations\ShowService as NavigationShowService;
use App\Services\Redis\Client\RedisService;
use Livewire\Component;
class Header extends Component
{

    public $pageToRender="header_default";
    public $isOpen = false;
    public $navigations = [];
    public $siteLogo = null;
    public $siteLogoWidth = 120;
    public $siteTitle = 'Tripcart';
    public $siteTagline = 'Awesome Travels';
    public $showSiteTitle = false;
    public $showSiteTagline = false;
    public $siteFavicon = '/images/fav-icon.svg';
    public $showLinkLogo = false;
    public $linkLogoUrl = null;
    public $menu_id = 'default';
    public $stickyMenu = false;
    public $linkWhatsapp = false;
    public $contact_email = 'email@domain.com';
    public $contact_phone = '+1234567890';
    public $social_icons = [];
    public $social_icon_urls = [];
    public $button_label = 'Departure Calendar';
    public $button_url = '#';

    public $siteTitleFont='26px';
    public $siteTaglineFont='14px';
    public $siteNavigationMenuFont='16px';
    public $siteNavigationSubMenuWidth='344px';
    public $siteNavigationStickyLogoWidth='50px';

    public $siteTitleColor='255, 255, 255';
    public $siteTaglineColor='255, 255, 255';
    public $navigationMenuColor='255, 255, 255';
    public $navigationSubMenuColor='255, 255, 255';
    public $topBackgroundColor='48, 55, 79';
    public $topTextColor='255, 255, 255';
    public $topIconColor = '42, 133, 255';
    public $topSocialColor = '217, 217, 217';
    public $mainBackgroundColor = '217, 217, 217';
    public $mainBackgroundTextColor = '0, 0, 0';
    public $buttonBackgroundColor = '42, 133, 255';
    public $buttonTextColor = '255, 255, 255';
    public $componentIndex;
    public $customcss;

    public function mount(): void
    {
        $agency = agency();
            $userPageBlock = UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', '%header%');
                })
                ->first();
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'header_default';
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        if ($layout_settings) {
            $this->siteLogo = isset($layout_settings[0]->options->image->value->path) ? $layout_settings[0]->options->image->value->path : null;
            $this->siteLogoWidth = isset($layout_settings[1]->value) ? $layout_settings[1]->value : '120';
            $this->siteTitle = isset($layout_settings[2]->value) ? $layout_settings[2]->value : null;
            $this->siteTagline = isset($layout_settings[3]->value) ? $layout_settings[3]->value : null;
            $this->showSiteTitle = isset($layout_settings[4]->value) ? $layout_settings[4]->value : false;
            $this->showSiteTagline = isset($layout_settings[5]->value) ? $layout_settings[5]->value : false;
            $this->showLinkLogo = isset($layout_settings[6]->fields[0]->value) ? $layout_settings[6]->fields[0]->value : false;
            $this->linkLogoUrl = isset($layout_settings[6]->fields[0]->value) ? $layout_settings[6]->fields[1]->value : null;
            $this->siteFavicon = isset($layout_settings[7]->options->image->value->path) ? $layout_settings[7]->options->image->value->path : '/images/fav-icon.svg';
            $this->menu_id = (isset($layout_settings[8]->menu_id->slug) && $layout_settings[8]->menu_id->slug) ? $layout_settings[8]->menu_id->slug : null;
            $this->stickyMenu = isset($layout_settings[9]->value) ? $layout_settings[9]->value : false;
            $this->linkWhatsapp = isset($layout_settings[10]->value) ? $layout_settings[10]->value : false;
            $this->contact_email = isset($layout_settings[11]->fields[0]->value) ? $layout_settings[11]->fields[0]->value : null;
            $this->contact_phone = isset($layout_settings[11]->fields[1]->value) ? $layout_settings[11]->fields[1]->value : null;
            $this->social_icons = isset($layout_settings[12]->value) ? $layout_settings[12]->value : [];
            $this->social_icon_urls = isset($layout_settings[12]->url) ? $layout_settings[12]->url : [];
            $this->button_label = isset($layout_settings[13]->fields[0]->value) ? $layout_settings[13]->fields[0]->value : null;
            $this->button_url = isset($layout_settings[13]->fields[1]->value) ? $layout_settings[13]->fields[1]->value : null;
        }
        if ($style_settings) {
            $this->siteTitleFont = isset($style_settings[0]->options->site_title_font->value) ? $style_settings[0]->options->site_title_font->value . 'px' : '26px';
            $this->siteTaglineFont = isset($style_settings[0]->options->site_tagline_font->value) ? $style_settings[0]->options->site_tagline_font->value . 'px' : '14px';
            $this->siteNavigationMenuFont = isset($style_settings[0]->options->navigation_menu_font->value) ? $style_settings[0]->options->navigation_menu_font->value . 'px' : '16px';
            $this->siteNavigationSubMenuWidth = isset($style_settings[0]->options->submenu_width->value) ? $style_settings[0]->options->submenu_width->value . 'px' : '344px';
            $this->siteNavigationStickyLogoWidth = isset($style_settings[0]->options->sticky_logo_width->value) ? $style_settings[0]->options->sticky_logo_width->value . 'px' : '50px';
            $this->siteTitleColor = isset($style_settings[1]->value) ? $this->hexToRgb($style_settings[1]->value) : '0, 0, 0';
            $this->siteTaglineColor = isset($style_settings[2]->value) ? $this->hexToRgb($style_settings[2]->value) : '0, 0, 0';
            $this->navigationMenuColor = isset($style_settings[3]->value) ? $this->hexToRgb($style_settings[3]->value) : '0, 0, 0';
            $this->navigationSubMenuColor = isset($style_settings[4]->value) ? $this->hexToRgb($style_settings[4]->value) : '0, 0, 0';
            $this->topBackgroundColor = isset($style_settings[5]->value) ? $this->hexToRgb($style_settings[5]->value) : '48, 55, 79';
            $this->topTextColor = isset($style_settings[6]->value) ? $this->hexToRgb($style_settings[6]->value) : '255, 255, 255';
            $this->topIconColor = isset($style_settings[7]->value) ? $this->hexToRgb($style_settings[7]->value) : '42, 133, 255';
            $this->topSocialColor = isset($style_settings[8]->value) ? $this->hexToRgb($style_settings[8]->value) : '217, 217, 217';
            $this->mainBackgroundColor = isset($style_settings[9]->value) ? $this->hexToRgb($style_settings[9]->value) : '217, 217, 217';
            $this->mainBackgroundTextColor = isset($style_settings[10]->value) ? $this->hexToRgb($style_settings[10]->value) : '0, 0, 0';
            $this->buttonBackgroundColor = isset($style_settings[11]->value) ? $this->hexToRgb($style_settings[11]->value) : '42, 133, 255';
            $this->buttonTextColor = isset($style_settings[12]->value) ? $this->hexToRgb($style_settings[12]->value) : '255, 255, 255';
            $this->customcss = isset($style_settings[13]) ? $style_settings[13] : null;
        }
        $redisService = new RedisService();
        $this->navigations = $redisService->get('navigation');
        if (!$this->navigations) {
            $headerCacheService = new HeaderCacheService();
            $headerCacheService->setCache($agency, $this->menu_id);
            $this->navigations = $redisService->get('navigation');
        }
        $this->componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock? $userPageBlock->id:'104812')));
    }

    public function toggleMenu()
    {
        $this->isOpen = !$this->isOpen;
        $this->dispatch('handleNavigation');
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
                [
                    'siteLogo'=>$this->siteLogo,
                    'siteLogoWidth'=>$this->siteLogoWidth,
                    'navigations'=>$this->navigations,
                    'isOpen'=>$this->isOpen,
                    'siteTitle'=>$this->siteTitle,
                    'siteTagline'=>$this->siteTagline,
                    'showSiteTitle'=>$this->showSiteTitle,
                    'showSiteTagline'=>$this->showSiteTagline,
                    'siteFavicon'=>$this->siteFavicon,
                    'stickyMenu'=>$this->stickyMenu,
                    'contact_email'=>$this->contact_email,
                    'contact_phone'=>$this->contact_phone,
                    'social_icons'=>$this->social_icons,
                    'social_icon_urls'=>$this->social_icon_urls,
                    'button_label'=>$this->button_label,
                    'button_url'=>$this->button_url,
                    'siteTitleFont'=>$this->siteTitleFont,
                    'siteTaglineFont'=>$this->siteTaglineFont,
                    'siteNavigationMenuFont'=>$this->siteNavigationMenuFont,
                    'siteNavigationSubMenuWidth'=>$this->siteNavigationSubMenuWidth,
                    'siteNavigationStickyLogoWidth'=>$this->siteNavigationStickyLogoWidth,
                    'siteTitleColor'=>$this->siteTitleColor,
                    'siteTaglineColor'=>$this->siteTaglineColor,
                    'navigationMenuColor'=>$this->navigationMenuColor,
                    'navigationSubMenuColor'=>$this->navigationSubMenuColor,
                    'topBackgroundColor'=>$this->topBackgroundColor,
                    'topTextColor'=>$this->topTextColor,
                    'topIconColor'=>$this->topIconColor,
                    'topSocialColor'=>$this->topSocialColor,
                    'mainBackgroundColor'=>$this->mainBackgroundColor,
                    'mainBackgroundTextColor'=>$this->mainBackgroundTextColor,
                    'buttonBackgroundColor'=>$this->buttonBackgroundColor,
                    'buttonTextColor'=>$this->buttonTextColor,
                    'render_page'=>$this->pageToRender,
                    'componentIndex'=>$this->componentIndex,
                    'customcss'=>$this->customcss,
                    'linkWhatsapp'=>$this->linkWhatsapp,
                    'showLinkLogo'=>$this->showLinkLogo,
                    'linkLogoUrl'=>$this->linkLogoUrl,
                ]
        );
        // return view('livewire.header');
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
}
