<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\GlobalSetting;
use App\Models\AgencyNavigation;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\Services\Navigations\ShowService as NavigationShowService;
use Livewire\Component;

class Header extends Component
{

    public $pageToRender="header_default";
    public $isOpen = false;
    public $navigations = [];
    public $siteLogo = null;
    public $siteTitle = 'TravelSass';
    public $siteTagline = 'Awesome Travels';
    public $showSiteTitle = false;
    public $showSiteTagline = false;
    public $siteFavicon = '/images/travelLogo.svg';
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

    // Color setting variables

    public $bodyColor = '0, 0, 0';
    public $headingColor = '0, 0, 0';
    public $brandColor = '42, 133, 255';

    // Button setting varibales
    
    public $btnFontSize = '16px';
    public $btnBorderRadiusTop = '8px';
    public $btnBorderRadiusRight = '8px';
    public $btnBorderRadiusBottom = '8px';
    public $btnBorderRadiusLeft = '8px';
    public $btnFontColor = '255, 255, 255';
    public $btnBgColor = '42, 133, 255';
    public $btnBorderColor = '42, 133, 255';
    public $btnHoverFontColor = '42, 133, 255';
    public $btnHoverBgColor = '255, 255, 255';
    public $btnHoverBorderColor = '42, 133, 255';
    
    // Typography setting variables
    
    public $bodyFontFamily = "Inter, sans-serif";
    public $bodyTextSize = '1rem';
    public $headingFontFamily = "Inter, sans-serif";
    public $h1Size = '4.5rem';
    public $h2Size = '2.5rem';
    public $h3Size = '2rem';
    public $h4Size = '1.5rem';
    public $h5Size = '1.375rem';
    public $h6Size = '1.25rem';

    // Scroll to top setting variables

    public $isScrollToTopEnabled = 'true';
    public $scrollToTopBgColor = '42, 133, 255';
    public $scrollToTopSize = '1.3rem';
    public $scrollToTopRightOffset = '2.5rem';
    public $scrollToTopBottomOffset = '2.5rem';
    public $siteTitleColor='rgb(255, 255, 255)';
    public $siteTaglineColor='rgb(255, 255, 255)';
    public $navigationMenuColor='rgb(255, 255, 255)';
    public $topBackgroundColor='rgb(48, 55, 79)';
    public $topTextColor='rgb(255, 255, 255)';
    public $topIconColor = 'rgb(42, 133, 255)';
    public $topSocialColor = 'rgb(217, 217, 217)';
    public $mainBackgroundColor = 'rgb(217, 217, 217)';
    public $mainBackgroundTextColor = 'rgb(0, 0, 0)';
    public $buttonBackgroundColor = 'rgb(42, 133, 255)';
    public $buttonTextColor = 'rgb(255, 255, 255)';

    public function mount($navigations): void
    {
        $domain = request()->route('account');
        if ($domain) {
            $agency = Agency::where('domain', $domain)->first();
        }else{
            $url = request()->getHttpHost();
            $agency = Agency::where('custom_domain', "https://$url")->first();
        }
        //query to get userpageblock where user id is of auth user and blocklayout is of footer
        $globalSetting = GlobalSetting::where('agency_id', $agency->id)->first();

        $typographySetting = $globalSetting ? json_decode($globalSetting->typography_setting) : null;
        $buttonSetting = $globalSetting ? json_decode($globalSetting->button_setting) : null;
        $colorSetting = $globalSetting ? json_decode($globalSetting->color_setting) : null;
        $scrollToTopSetting = $globalSetting ? json_decode($globalSetting->scroll_to_top_setting) : null;
        $userPageBlock = UserPageBlock::where('user_id', $agency->user_id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%header%');
            })
            ->first();
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'header_default';
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        if ($layout_settings) {
            $this->siteLogo = $layout_settings && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value?$layout_settings[0]->options->image->value->path:null;
            $this->siteTitle = $layout_settings && $layout_settings[1]->value?$layout_settings[1]->value:null;
            $this->siteTagline = $layout_settings && $layout_settings[2]->value?$layout_settings[2]->value:null;
            $this->showSiteTitle = $layout_settings && $layout_settings[3]->value?$layout_settings[3]->value:false;
            $this->showSiteTagline = $layout_settings && $layout_settings[4]->value?$layout_settings[4]->value:false;
            $this->siteFavicon = $layout_settings && $layout_settings[5]->options && $layout_settings[5]->options->image && $layout_settings[5]->options->image->value?$layout_settings[5]->options->image->value->path:'/images/travelLogo.svg';
            $this->menu_id = $layout_settings && $layout_settings[6] && $layout_settings[6]->menu_id && $layout_settings[6]->menu_id->slug?$layout_settings[6]->menu_id->slug:null;
            $this->stickyMenu = $layout_settings && $layout_settings[7]->value?$layout_settings[7]->value:false;
            $this->contact_email = $layout_settings && $layout_settings[8]->fields && $layout_settings[8]->fields[0]->value?$layout_settings[8]->fields[0]->value:null;
            $this->contact_phone = $layout_settings && $layout_settings[8]->fields && $layout_settings[8]->fields[1]->value?$layout_settings[8]->fields[1]->value:null;
            $this->social_icons = $layout_settings && $layout_settings[9]->value?$layout_settings[9]->value:[];
            $this->social_icon_urls = $layout_settings && $layout_settings[9]->url?$layout_settings[9]->url:[];
            $this->button_label =  $layout_settings && $layout_settings[10]->fields && $layout_settings[10]->fields[0]->value?$layout_settings[10]->fields[0]->value:null;
            $this->button_url =$layout_settings && $layout_settings[10]->fields && $layout_settings[10]->fields[1]->value?$layout_settings[10]->fields[1]->value:null;
        }
        if ($style_settings) {
            $this->siteTitleFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_title_font->value.'px':'26px';
            $this->siteTaglineFont= $style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->site_tagline_font->value.'px':'14px';
            $this->siteNavigationMenuFont=$style_settings && $style_settings[0] && $style_settings[0]->options?$style_settings[0]->options->navigation_menu_font->value.'px':'16px';
            $this->siteTitleColor= $style_settings && $style_settings[1] && $style_settings[1]->value? $this->hexToRgb($style_settings[1]->value) :'0, 0, 0';
            $this->siteTaglineColor=$style_settings && $style_settings[2] && $style_settings[2]->value? $this->hexToRgb($style_settings[2]->value) :'0, 0, 0';
            $this->navigationMenuColor=$style_settings && $style_settings[3] && $style_settings[3]->value? $this->hexToRgb($style_settings[3]->value) :'0, 0, 0';
            $this->topBackgroundColor=$style_settings && $style_settings[4] && $style_settings[4]->value? $this->hexToRgb($style_settings[4]->value) : '48, 55, 79';
            $this->topTextColor=$style_settings && $style_settings[5] && $style_settings[5]->value? $this->hexToRgb($style_settings[5]->value) :'255, 255, 255';
            $this->topIconColor = $style_settings && $style_settings[6] && $style_settings[6]->value? $this->hexToRgb($style_settings[6]->value) :'42, 133, 255';
            $this->topSocialColor = $style_settings && $style_settings[7] && $style_settings[7]->value? $this->hexToRgb($style_settings[7]->value) :'217, 217, 217';
            $this->mainBackgroundColor = $style_settings && $style_settings[8] && $style_settings[8]->value? $this->hexToRgb($style_settings[8]->value) :'217, 217, 217';
            $this->mainBackgroundTextColor = $style_settings && $style_settings[9] && $style_settings[9]->value? $this->hexToRgb($style_settings[9]->value) :'0, 0, 0';
            $this->buttonBackgroundColor = $style_settings && $style_settings[10] && $style_settings[10]->value? $this->hexToRgb($style_settings[10]->value) :'42, 133, 255';
            $this->buttonTextColor = $style_settings && $style_settings[11] && $style_settings[11]->value? $this->hexToRgb($style_settings[11]->value) :'255, 255, 255';
        }
        if ($globalSetting) {
            $this->bodyTextSize = $globalSetting && $typographySetting && $typographySetting->base_font && $typographySetting->base_font->font_size? $typographySetting->base_font->font_size->value . $typographySetting->base_font->font_size->unit : '1rem';
            $this->bodyFontFamily = $globalSetting && $typographySetting && $typographySetting->base_font && $typographySetting->base_font->font_family ? $typographySetting->base_font->font_family->value : 'Inter, sans-serif';
            $this->headingFontFamily = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->font_family ? $typographySetting->heading_font->font_family->value : 'Inter, sans-serif';
            $this->h1Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h1 ? $typographySetting->heading_font->heading_type->h1->font_size->value . $typographySetting->heading_font->font->unit : '4.5rem';
            $this->h2Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h2 ? $typographySetting->heading_font->heading_type->h2->font_size->value . $typographySetting->heading_font->font->unit : '2.5rem';
            $this->h3Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h3 ? $typographySetting->heading_font->heading_type->h3->font_size->value . $typographySetting->heading_font->font->unit : '2rem';
            $this->h4Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h4 ? $typographySetting->heading_font->heading_type->h4->font_size->value . $typographySetting->heading_font->font->unit : '1.5rem';
            $this->h5Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h5 ? $typographySetting->heading_font->heading_type->h5->font_size->value . $typographySetting->heading_font->font->unit : '1.375rem';
            $this->h6Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h6 ? $typographySetting->heading_font->heading_type->h6->font_size->value . $typographySetting->heading_font->font->unit : '1.25rem';
            $this->btnFontSize = $globalSetting && $buttonSetting && $buttonSetting->font_size ? $buttonSetting->font_size->value . $buttonSetting->font_size->unit : '16px';
            $this->btnBorderRadiusTop = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->border_radius ? $buttonSetting->button_type_settings->normal->border_radius->top . $buttonSetting->button_type_settings->normal->border_radius->unit : '8px';
            $this->btnBorderRadiusRight = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->border_radius ? $buttonSetting->button_type_settings->normal->border_radius->right . $buttonSetting->button_type_settings->normal->border_radius->unit : '8px';
            $this->btnBorderRadiusBottom = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->border_radius ? $buttonSetting->button_type_settings->normal->border_radius->bottom . $buttonSetting->button_type_settings->normal->border_radius->unit : '8px';
            $this->btnBorderRadiusLeft = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->border_radius ? $buttonSetting->button_type_settings->normal->border_radius->left . $buttonSetting->button_type_settings->normal->border_radius->unit : '8px';
            $this->btnFontColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->text_color ? $this->hexToRgb($buttonSetting->button_type_settings->normal->text_color->color) : '255, 255, 255';
            $this->btnBgColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->bg_color ? $this->hexToRgb($buttonSetting->button_type_settings->normal->bg_color->color) : ($globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->brand->color) : '42, 133, 255');
            $this->btnBorderColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->normal && $buttonSetting->button_type_settings->normal->border_color ? $this->hexToRgb($buttonSetting->button_type_settings->normal->border_color->color) : '42, 133, 255';
            $this->btnHoverFontColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->hover && $buttonSetting->button_type_settings->hover->text_color ? $this->hexToRgb($buttonSetting->button_type_settings->hover->text_color->color) : ($globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->brand->color) : '42, 133, 255');
            $this->btnHoverBgColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->hover && $buttonSetting->button_type_settings->hover->bg_color ? $this->hexToRgb($buttonSetting->button_type_settings->hover->bg_color->color) : '255, 255, 255';
            $this->btnHoverBorderColor = $globalSetting && $buttonSetting && $buttonSetting->button_type_settings && $buttonSetting->button_type_settings->hover && $buttonSetting->button_type_settings->hover->border_color ? $this->hexToRgb($buttonSetting->button_type_settings->hover->border_color->color) : ($globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->brand->color) : '42, 133, 255');
            $this->brandColor = $globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->brand->color) : '42, 133, 255';
            $this->bodyColor = $globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->body_text->color) : '0, 0, 0';
            $this->headingColor = $globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->heading->color) : '0, 0, 0';
            $this->isScrollToTopEnabled = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->enable_scroll_to_top ? ($scrollToTopSetting->enable_scroll_to_top ? 'true' : 'false') : 'false';
            $this->scrollToTopBgColor = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->bg_color ? $this->hexToRgb($scrollToTopSetting->bg_color->color) : '255, 255, 255';
            $this->scrollToTopSize = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->size ? $scrollToTopSetting->size->value . $scrollToTopSetting->size->unit : '1.3rem';
            $this->scrollToTopRightOffset = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->right_offset ? $scrollToTopSetting->right_offset->value . $scrollToTopSetting->right_offset->unit : '2.5rem';
            $this->scrollToTopBottomOffset = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->bottom_offset ? $scrollToTopSetting->bottom_offset->value . $scrollToTopSetting->bottom_offset->unit : '2.5rem';
        }
        //convert background color from hex to rgb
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
            $showService = new NavigationShowService($menu->menus);
            $slugs = $showService->flatten()->group()->slugify(auth()->id())->generate();
            $this->navigations = $slugs;
        }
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
                    'siteTitleColor'=>$this->siteTitleColor,
                    'siteTaglineColor'=>$this->siteTaglineColor,
                    'navigationMenuColor'=>$this->navigationMenuColor,
                    'topBackgroundColor'=>$this->topBackgroundColor,
                    'topTextColor'=>$this->topTextColor,
                    'topIconColor'=>$this->topIconColor,
                    'topSocialColor'=>$this->topSocialColor,
                    'mainBackgroundColor'=>$this->mainBackgroundColor,
                    'mainBackgroundTextColor'=>$this->mainBackgroundTextColor,
                    'buttonBackgroundColor'=>$this->buttonBackgroundColor,
                    'buttonTextColor'=>$this->buttonTextColor,
                    'render_page'=>$this->pageToRender,
                    'h1Size' => $this->h1Size,
                    'h2Size' => $this->h2Size,
                    'h3Size' => $this->h3Size,
                    'h4Size' => $this->h4Size,
                    'h5Size' => $this->h5Size,
                    'h6Size' => $this->h6Size,
                    'bodyTextSize' => $this->bodyTextSize,
                    'bodyFontFamily' => $this->bodyFontFamily,
                    'headingFontFamily' => $this->headingFontFamily,
                    'btnFontSize' => $this->btnFontSize,
                    'btnBorderRadiusTop' => $this->btnBorderRadiusTop,
                    'btnBorderRadiusRight' => $this->btnBorderRadiusRight,
                    'btnBorderRadiusBottom' => $this->btnBorderRadiusBottom,
                    'btnBorderRadiusLeft' => $this->btnBorderRadiusLeft,
                    'btnFontColor' => $this->btnFontColor,
                    'btnBgColor' => $this->btnBgColor,
                    'btnBorderColor' => $this->btnBorderColor,
                    'btnHoverFontColor' => $this->btnHoverFontColor,
                    'btnHoverBgColor' => $this->btnHoverBgColor,
                    'btnHoverBorderColor' => $this->btnHoverBorderColor,
                    'headingColor' => $this->headingColor,
                    'brandColor' => $this->brandColor,
                    'bodyColor' => $this->bodyColor,
                    'isScrollToTopEnabled' => $this->isScrollToTopEnabled,
                    'scrollToTopBgColor' => $this->scrollToTopBgColor,
                    'scrollToTopSize' => $this->scrollToTopSize,
                    'scrollToTopRightOffset' => $this->scrollToTopRightOffset,
                    'scrollToTopBottomOffset' => $this->scrollToTopBottomOffset,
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
