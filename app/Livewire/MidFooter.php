<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserPageBlock;
use App\Models\AgencyNavigation;
use Illuminate\Support\Facades\Blade;
use App\Services\Navigations\ShowService as NavigationShowService;
use Illuminate\Support\Facades\Cache;
class MidFooter extends Component
{
    public $layout_settings;
    public $style_settings;
    public $pageToRender;
    public $componentIndex;
    public $footerTextColor = '255, 255, 255';
    public $footerBgColor = '16, 16, 17';
    public $logoMaxWidth;
    public $showLogo;
    public $siteLogo;
    public $navigations_2_title;
    public $navigations_2;
    public $navigations_3_title;
    public $navigations_3;
    public $navigations_4_title;
    public $navigations_4;
    public $navigations_5_title;
    public $navigations_5;
    public $social_icons;
    public $social_icon_urls;
    public $shouldApplyGridClass = false;
    public $footerMenuFontSize;

    public function mount()
    {
        $agency = agency();
        $user_block_header_cache_name = "user_block_header_{$agency->id}";
        if (Cache::has($user_block_header_cache_name)) {
            $headerPageBlock = Cache::get($user_block_header_cache_name);
        }else{
            $headerPageBlock = UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', '%header%');
                })
                ->first();
            Cache::put($user_block_header_cache_name, $headerPageBlock, now()->addDay());
        }   
        $headerSiteLogo = null;
        $this->social_icons = null;
        $this->social_icon_urls = null;
        $this->shouldApplyGridClass = false;
        if ($headerPageBlock) {
            $header_settings = $headerPageBlock->settings?json_decode($headerPageBlock->settings):null;
            $header_layout_settings = $header_settings?$header_settings[0]->layout_settings:null;
            if ($header_layout_settings) {
                $headerSiteLogo = $header_layout_settings && $header_layout_settings[0]->options && $header_layout_settings[0]->options->image && $header_layout_settings[0]->options->image->value?$header_layout_settings[0]->options->image->value->path:null;
                $this->social_icons = $header_layout_settings && $header_layout_settings[10]->value?$header_layout_settings[10]->value:[];
                $this->social_icon_urls = $header_layout_settings && $header_layout_settings[10]->url?$header_layout_settings[10]->url:[];
            }
        }
        $user_block_mid_footer_cache_name = "user_block_mid_footer_{$agency->id}";
        if (Cache::has($user_block_mid_footer_cache_name)) {
            $userPageBlock = Cache::get($user_block_mid_footer_cache_name);
        }else{
            $userPageBlock = $agency ? UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', '%mid_footer%');
                })
                ->first() : null;
            Cache::put($user_block_mid_footer_cache_name, $userPageBlock, now()->addDay());
        }   
        
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'mid_footer_default';
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $this->layout_settings = $settings?$settings[0]->layout_settings:null;
        $this->style_settings = $settings?$settings[1]->style_settings:null;
        $this->componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock? $userPageBlock->id:'108812')));
        if ($this->style_settings) {
            $this->footerTextColor= $this->style_settings[1] && $this->style_settings[1]->value ?$this->hexToRgb($this->style_settings[1]->value):'255,255,255';
            $this->footerBgColor= $this->style_settings[0] && $this->style_settings[0]->value ?$this->hexToRgb($this->style_settings[0]->value):'16, 16, 17';
            $this->footerMenuFontSize = $this->style_settings && $this->style_settings[2] && $this->style_settings[2]->options?$this->style_settings[2]->options->menu->value.'px':'16px';
        }
        if ($this->layout_settings) {
            $this->logoMaxWidth = $this->layout_settings && $this->layout_settings[2] && $this->layout_settings[2]->value?$this->layout_settings[2]->value.'px':'120px';
            $this->showLogo = $this->layout_settings && $this->layout_settings[0] && $this->layout_settings[0]->value;
            $this->siteLogo = $this->layout_settings && $this->layout_settings[1]->options && $this->layout_settings[1]->options->image && $this->layout_settings[1]->options->image->value?$this->layout_settings[1]->options->image->value->path:null;
            if ($this->showLogo && !$this->siteLogo) {
                $this->siteLogo = $headerSiteLogo;
            }
            $menu_id_2 = $this->layout_settings && $this->layout_settings[5] && $this->layout_settings[5]->menu_id && property_exists($this->layout_settings[5]->menu_id, 'slug') && $this->layout_settings[5]->menu_id->slug?$this->layout_settings[5]->menu_id->slug:null;

            // Getting svgs from icons.json
            if (isset($this->layout_settings[4]->features)) {
                $iconList = file_get_contents(public_path('icons/icons.json'));
                $icons = json_decode($iconList, true);
                foreach ($this->layout_settings[4]->features as $feature) {
                    if (isset($feature[0]->value)) {
                        $feature[0]->path = $icons[$feature[0]->value]['path'];
                        $feature[0]->viewBox = $icons[$feature[0]->value]['viewBox'];
                    }
                }
            }
            if ($menu_id_2) {
                $this->navigations_2_title = $this->layout_settings && $this->layout_settings[5] && $this->layout_settings[5]->menu_id && property_exists($this->layout_settings[5]->menu_id, 'name') && $this->layout_settings[5]->menu_id->name?$this->layout_settings[5]->menu_id->name:'Default';
                $this->navigations_2 = $this->getMenuNavigations($menu_id_2,$agency);
            }else{
                $menu_id_2 = $this->layout_settings && $this->layout_settings[5] && $this->layout_settings[5]->menu_id && property_exists($this->layout_settings[5]->menu_id, 'value') && $this->layout_settings[5]->menu_id->value?$this->layout_settings[5]->menu_id->value:null;
                if ($menu_id_2) {
                    $this->navigations_2_title = $this->layout_settings && $this->layout_settings[5] && $this->layout_settings[5]->menu_id && property_exists($this->layout_settings[5]->menu_id, 'name') && $this->layout_settings[5]->menu_id->name?$this->layout_settings[5]->menu_id->name:'Default';
                    $this->navigations_2 = $this->getMenuNavigations($menu_id_2,$agency);
                }
            }
            $menu_id_3 = $this->layout_settings && $this->layout_settings[6] && $this->layout_settings[6]->menu_id && property_exists($this->layout_settings[6]->menu_id, 'slug') && $this->layout_settings[6]->menu_id->slug?$this->layout_settings[6]->menu_id->slug:null;
            if ($menu_id_3) {
                $this->navigations_3_title = $this->layout_settings && $this->layout_settings[6] && $this->layout_settings[6]->menu_id && property_exists($this->layout_settings[6]->menu_id, 'name') && $this->layout_settings[6]->menu_id->name?$this->layout_settings[6]->menu_id->name:'Default';
                $this->navigations_3 = $this->getMenuNavigations($menu_id_3,$agency);
            }else{
                $menu_id_3 = $this->layout_settings && $this->layout_settings[6] && $this->layout_settings[6]->menu_id && property_exists($this->layout_settings[6]->menu_id, 'value') && $this->layout_settings[6]->menu_id->value?$this->layout_settings[6]->menu_id->value:null;
                if ($menu_id_3) {
                    $this->navigations_3_title = $this->layout_settings && $this->layout_settings[6] && $this->layout_settings[6]->menu_id && property_exists($this->layout_settings[6]->menu_id, 'name') && $this->layout_settings[6]->menu_id->name?$this->layout_settings[6]->menu_id->name:'Default';
                    $this->navigations_3 = $this->getMenuNavigations($menu_id_3,$agency);
                }
            }
            $menu_id_4 = $this->layout_settings && $this->layout_settings[7] && $this->layout_settings[7]->menu_id && property_exists($this->layout_settings[7]->menu_id, 'slug') && $this->layout_settings[7]->menu_id->slug?$this->layout_settings[7]->menu_id->slug:null;
            if ($menu_id_4) {
                $this->navigations_4_title = $this->layout_settings && $this->layout_settings[7] && $this->layout_settings[7]->menu_id && property_exists($this->layout_settings[7]->menu_id, 'name') && $this->layout_settings[7]->menu_id->name?$this->layout_settings[7]->menu_id->name:'Default';
                $this->navigations_4 = $this->getMenuNavigations($menu_id_4,$agency);
            }else{
                $menu_id_4 = $this->layout_settings && $this->layout_settings[7] && $this->layout_settings[7]->menu_id && property_exists($this->layout_settings[7]->menu_id, 'value') && $this->layout_settings[7]->menu_id->value?$this->layout_settings[7]->menu_id->value:null;
                if ($menu_id_4) {
                    $this->navigations_4_title = $this->layout_settings && $this->layout_settings[7] && $this->layout_settings[7]->menu_id && property_exists($this->layout_settings[7]->menu_id, 'name') && $this->layout_settings[7]->menu_id->name?$this->layout_settings[7]->menu_id->name:'Default';
                    $this->navigations_4 = $this->getMenuNavigations($menu_id_4,$agency);
                }
            }
            $menu_id_5 = $this->layout_settings && $this->layout_settings[8] && $this->layout_settings[8]->menu_id && property_exists($this->layout_settings[8]->menu_id, 'slug') && $this->layout_settings[8]->menu_id->slug?$this->layout_settings[8]->menu_id->slug:null;
            if ($menu_id_5) {
                $this->navigations_5_title = $this->layout_settings && $this->layout_settings[8] && $this->layout_settings[8]->menu_id && property_exists($this->layout_settings[8]->menu_id, 'name') && $this->layout_settings[8]->menu_id->name?$this->layout_settings[8]->menu_id->name:'Default';
                $this->navigations_5 = $this->getMenuNavigations($menu_id_5,$agency);
            }else{
                $menu_id_5 = $this->layout_settings && $this->layout_settings[8] && $this->layout_settings[8]->menu_id && property_exists($this->layout_settings[8]->menu_id, 'value') && $this->layout_settings[8]->menu_id->value?$this->layout_settings[8]->menu_id->value:null;
                if ($menu_id_5) {
                    $this->navigations_5_title = $this->layout_settings && $this->layout_settings[8] && $this->layout_settings[8]->menu_id && property_exists($this->layout_settings[8]->menu_id, 'name') && $this->layout_settings[8]->menu_id->name?$this->layout_settings[8]->menu_id->name:'Default';
                    $this->navigations_5 = $this->getMenuNavigations($menu_id_5,$agency);
                }
            }
            $this->shouldApplyGridClass = (($menu_id_2 && $menu_id_3) || ($menu_id_2 && $menu_id_4) || ($menu_id_2 && $menu_id_5) || ($menu_id_3 && $menu_id_4) || ($menu_id_3 && $menu_id_5) || ($menu_id_4 && $menu_id_5))?true:false;
        }
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
        [
            'layout_settings'=>$this->layout_settings,
            'style_settings'=>$this->style_settings,
            'componentIndex'=>$this->componentIndex,
            'footerTextColor'=>$this->footerTextColor,
            'footerBgColor'=>$this->footerBgColor,
            'logoMaxWidth'=>$this->logoMaxWidth,
            'showLogo'=>$this->showLogo,
            'siteLogo'=>$this->siteLogo,
            'navigations_2_title'=>$this->navigations_2_title,
            'navigations_2'=>$this->navigations_2,
            'navigations_3_title'=>$this->navigations_3_title,
            'navigations_3'=>$this->navigations_3,
            'navigations_4_title'=>$this->navigations_4_title,
            'navigations_4'=>$this->navigations_4,
            'navigations_5_title'=>$this->navigations_5_title,
            'navigations_5'=>$this->navigations_5,
            'social_icons'=>$this->social_icons,
            'social_icon_urls'=>$this->social_icon_urls,
            'shouldApplyGridClass'=>$this->shouldApplyGridClass,
            'footerMenuFontSize'=>$this->footerMenuFontSize,
        ]);
    }
    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
    private function getMenuNavigations($menu_id,$agency)
    {
        $menu = AgencyNavigation::with([
            'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
        ])
            ->where('slug', $menu_id)
            ->where('agency_id', $agency->id)
            ->first(['title', 'id']);
        if ($menu) {
            $showService = new NavigationShowService($menu->menus);
            $slugs = $showService->flatten()->group()->slugify($agency->user_id)->generate();
            return $slugs;
        }elseif ($menu_id=='default'){
            return $agency->navigationMenuProvider();
        }else{
            return ;
        }
    }
}
