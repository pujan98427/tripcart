<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Models\AgencyNavigation;
use Illuminate\Support\Facades\Blade;
use App\Services\Navigations\ShowService as NavigationShowService;

class MidFooter extends ComponentBuilder
{
    public function __construct(
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $agency = agency();
        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        //header block
        $headerPageBlock = UserPageBlock::where('user_id', $agency->user_id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%header%');
            })
            ->first();
        $headerSiteLogo = null;
        $social_icons = null;
        $social_icon_urls = null;
        if ($headerPageBlock) {
            $header_settings = $headerPageBlock->settings?json_decode($headerPageBlock->settings):null;
            $header_layout_settings = $header_settings?$header_settings[0]->layout_settings:null;
            if ($header_layout_settings) {
                $headerSiteLogo = $header_layout_settings && $header_layout_settings[0]->options && $header_layout_settings[0]->options->image && $header_layout_settings[0]->options->image->value?$header_layout_settings[0]->options->image->value->path:null;
                $social_icons = $header_layout_settings && $header_layout_settings[10]->value?$header_layout_settings[10]->value:[];
                $social_icon_urls = $header_layout_settings && $header_layout_settings[10]->url?$header_layout_settings[10]->url:[];
            }
        }
        //
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        $pageToRender = $userPageBlock->blockLayout->identifier;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        $footerTextColor = null;
        $footerBgColor = null;
        $logoMaxWidth = null;
        $showLogo = false;
        $siteLogo = null;
        $navigations_2_title = null;
        $navigations_2 = null;
        $navigations_3_title = null;
        $navigations_3 = null;
        $navigations_4_title = null;
        $navigations_4 = null;
        $navigations_5_title = null;
        $navigations_5 = null;
        if ($style_settings) {
            $footerTextColor= $style_settings[1] && $style_settings[1]->value ?$this->hexToRgb($style_settings[1]->value):'rgb(255,255,255)';
            $footerBgColor= $style_settings[0] && $style_settings[0]->value ?$this->hexToRgb($style_settings[0]->value):'rgb(16,31,55)';
        }
        if ($layout_settings) {
            $logoMaxWidth = $layout_settings && $layout_settings[2] && $layout_settings[2]->value?$layout_settings[2]->value.'px':'120px';
            $showLogo = $layout_settings && $layout_settings[0] && $layout_settings[0]->value;
            $siteLogo = $layout_settings && $layout_settings[1]->options && $layout_settings[1]->options->image && $layout_settings[1]->options->image->value?$layout_settings[1]->options->image->value->path:null;
            if ($showLogo && !$siteLogo) {
                $siteLogo = $headerSiteLogo;
            }
            $menu_id_2 = $layout_settings && $layout_settings[5] && $layout_settings[5]->menu_id && property_exists($layout_settings[5]->menu_id, 'slug') && $layout_settings[5]->menu_id->slug?$layout_settings[5]->menu_id->slug:null;
            if ($menu_id_2) {
                $navigations_2_title = $layout_settings && $layout_settings[5] && $layout_settings[5]->menu_id && property_exists($layout_settings[5]->menu_id, 'name') && $layout_settings[5]->menu_id->name?$layout_settings[5]->menu_id->name:'Default';
                $navigations_2 = $this->getMenuNavigations($menu_id_2,$agency);
            }
            $menu_id_3 = $layout_settings && $layout_settings[6] && $layout_settings[6]->menu_id && property_exists($layout_settings[6]->menu_id, 'slug') && $layout_settings[6]->menu_id->slug?$layout_settings[6]->menu_id->slug:null;
            if ($menu_id_3) {
                $navigations_3_title = $layout_settings && $layout_settings[6] && $layout_settings[6]->menu_id && property_exists($layout_settings[6]->menu_id, 'name') && $layout_settings[6]->menu_id->name?$layout_settings[6]->menu_id->name:'Default';
                $navigations_3 = $this->getMenuNavigations($menu_id_3,$agency);
            }
            $menu_id_4 = $layout_settings && $layout_settings[7] && $layout_settings[7]->menu_id && property_exists($layout_settings[7]->menu_id, 'slug') && $layout_settings[7]->menu_id->slug?$layout_settings[7]->menu_id->slug:null;
            if ($menu_id_4) {
                $navigations_4_title = $layout_settings && $layout_settings[7] && $layout_settings[7]->menu_id && property_exists($layout_settings[7]->menu_id, 'name') && $layout_settings[7]->menu_id->name?$layout_settings[7]->menu_id->name:'Default';
                $navigations_4 = $this->getMenuNavigations($menu_id_4,$agency);
            }
            $menu_id_5 = $layout_settings && $layout_settings[8] && $layout_settings[8]->menu_id && property_exists($layout_settings[8]->menu_id, 'slug') && $layout_settings[8]->menu_id->slug?$layout_settings[8]->menu_id->slug:null;
            if ($menu_id_5) {
                $navigations_5_title = $layout_settings && $layout_settings[8] && $layout_settings[8]->menu_id && property_exists($layout_settings[8]->menu_id, 'name') && $layout_settings[8]->menu_id->name?$layout_settings[8]->menu_id->name:'Default';
                $navigations_5 = $this->getMenuNavigations($menu_id_5,$agency);
            }

        }
        return Blade::render(
            'builder.' . $pageToRender,
            compact(
                'layout_settings',
                'style_settings',
                'componentIndex',
                'footerTextColor',
                'footerBgColor',
                'logoMaxWidth',
                'showLogo',
                'siteLogo',
                'navigations_2_title',
                'navigations_2',
                'navigations_3_title',
                'navigations_3',
                'navigations_4_title',
                'navigations_4',
                'navigations_5_title',
                'navigations_5',
                'social_icons',
                'social_icon_urls'
            )
        );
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
        }
    }
}
