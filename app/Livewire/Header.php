<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\GlobalSetting;
use App\Models\AgencyNavigation;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\Services\Navigations\ShowService as NavigationShowService;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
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
    public $menu_id = 'default';
    public $stickyMenu = false;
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

    public function mount($navigations): void
    {
        $agency = agency();
        $user_block_live_header_cache_name = "user_block_live_header_{$agency->id}";
        if (Cache::has($user_block_live_header_cache_name)) {
            $userPageBlock = Cache::get($user_block_live_header_cache_name);
        }else{
            $userPageBlock = UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', '%header%');
                })
                ->first();
            Cache::put($user_block_live_header_cache_name, $userPageBlock);
        }   
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'header_default';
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
            $this->siteFavicon = $layout_settings && $layout_settings[6]->options && $layout_settings[6]->options->image && $layout_settings[6]->options->image->value?$layout_settings[6]->options->image->value->path:'/images/fav-icon.svg';
            $this->menu_id = $layout_settings && $layout_settings[7] && $layout_settings[7]->menu_id && property_exists($layout_settings[7]->menu_id, 'slug') && $layout_settings[7]->menu_id->slug?$layout_settings[7]->menu_id->slug:null;
            $this->stickyMenu = $layout_settings && $layout_settings[8]->value?$layout_settings[8]->value:false;
            $this->contact_email = $layout_settings && $layout_settings[9]->fields && $layout_settings[9]->fields[0]->value?$layout_settings[9]->fields[0]->value:null;
            $this->contact_phone = $layout_settings && $layout_settings[9]->fields && $layout_settings[9]->fields[1]->value?$layout_settings[9]->fields[1]->value:null;
            $this->social_icons = $layout_settings && $layout_settings[10]->value?$layout_settings[10]->value:[];
            $this->social_icon_urls = $layout_settings && $layout_settings[10]->url?$layout_settings[10]->url:[];
            $this->button_label =  $layout_settings && $layout_settings[11]->fields && $layout_settings[11]->fields[0]->value?$layout_settings[11]->fields[0]->value:null;
            $this->button_url =$layout_settings && $layout_settings[11]->fields && $layout_settings[11]->fields[1]->value?$layout_settings[11]->fields[1]->value:null;
        }
        if ($style_settings) {
            $this->siteTitleFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_title_font->value.'px':'26px';
            $this->siteTaglineFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_tagline_font->value.'px':'14px';
            $this->siteNavigationMenuFont=$style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->navigation_menu_font->value.'px':'16px';
            $this->siteNavigationSubMenuWidth=$style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->submenu_width->value.'px':'344px';
            $this->siteTitleColor= $style_settings && $style_settings[1] && $style_settings[1]->value? $this->hexToRgb($style_settings[1]->value) :'0, 0, 0';
            $this->siteTaglineColor=$style_settings && $style_settings[2] && $style_settings[2]->value? $this->hexToRgb($style_settings[2]->value) :'0, 0, 0';
            $this->navigationMenuColor=$style_settings && $style_settings[3] && $style_settings[3]->value? $this->hexToRgb($style_settings[3]->value) :'0, 0, 0';
            $this->navigationSubMenuColor=$style_settings && $style_settings[4] && $style_settings[4]->value? $this->hexToRgb($style_settings[4]->value) :'0, 0, 0';
            $this->topBackgroundColor=$style_settings && $style_settings[5] && $style_settings[5]->value? $this->hexToRgb($style_settings[5]->value) : '48, 55, 79';
            $this->topTextColor=$style_settings && $style_settings[6] && $style_settings[6]->value? $this->hexToRgb($style_settings[6]->value) :'255, 255, 255';
            $this->topIconColor = $style_settings && $style_settings[7] && $style_settings[7]->value? $this->hexToRgb($style_settings[7]->value) :'42, 133, 255';
            $this->topSocialColor = $style_settings && $style_settings[8] && $style_settings[8]->value? $this->hexToRgb($style_settings[8]->value) :'217, 217, 217';
            $this->mainBackgroundColor = $style_settings && $style_settings[9] && $style_settings[9]->value? $this->hexToRgb($style_settings[9]->value) :'217, 217, 217';
            $this->mainBackgroundTextColor = $style_settings && $style_settings[10] && $style_settings[10]->value? $this->hexToRgb($style_settings[10]->value) :'0, 0, 0';
            $this->buttonBackgroundColor = $style_settings && $style_settings[11] && $style_settings[11]->value? $this->hexToRgb($style_settings[11]->value) :'42, 133, 255';
            $this->buttonTextColor = $style_settings && $style_settings[12] && $style_settings[12]->value? $this->hexToRgb($style_settings[12]->value) :'255, 255, 255';
            $this->customcss = $style_settings && $style_settings[13] ? $style_settings[13] : null;
        }
        $this->navigations = $navigations;
        if ($this->menu_id === 'default' || $this->menu_id===null) {
            $this->navigations = $navigations;
        }else{
            $menu = AgencyNavigation::with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
                ->where('slug', $this->menu_id)
                ->where('agency_id', $agency->id)
                ->first(['title', 'id']);
            
            if ($menu) {
                $showService = new NavigationShowService($menu->menus);
                $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();
                $this->navigations = $slugs;
            }else{
                $this->navigations = $navigations;
            }

            // Format the menu labels, removing the days and duration from the labels
            if($menu && count($menu->menus) > 0){
                $menu->menus->each(function ($singleMenu) {
                    $singleMenu->name = $this->getFormattedLabel($singleMenu->name);
                    $singleMenu->submenus->each(function ($subMenu) {
                        $subMenu->name = $this->getFormattedLabel($subMenu->name);
                        $subMenu->submenus->each(function ($subMenus) {
                            $subMenus->name = $this->getFormattedLabel($subMenus->name);
                        });
                    });
                });
            }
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
                ]
        );
        // return view('livewire.header');
    }

    private function getFormattedLabel($label)
    {
        return preg_replace('/\s*\(.*?(day|days)\)/i', '', $label);
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
}
