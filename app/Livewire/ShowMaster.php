<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\GlobalSetting;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Jenssegers\Agent\Facades\Agent;

class ShowMaster extends Component
{

    // Color setting variables

    public $bodyColor = '64, 73, 104';
    public $headingColor = '17, 19, 34';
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
    public $bodyTextSize = '18px';
    public $headingFontFamily = "Inter, sans-serif";
    public $h1Size = '56px';
    public $h2Size = '48px';
    public $h3Size = '42px';
    public $h4Size = '36px';
    public $h5Size = '28px';
    public $h6Size = '24px';

    // Scroll to top setting variables

    public $isScrollToTopEnabled = 'true';
    public $scrollToTopBgColor = '42, 133, 255';
    public $scrollToTopSize = '1.3em';
    public $scrollToTopRightOffset = '1.11em';
    public $scrollToTopBottomOffset = '4.44em';

    public $bodyFontLink;
    public $headingFontLink;

    public function mount(){
        $agency = agency();
        $agency_global_setting_cache_name = "agency_global_setting_{$agency->id}";
        if (Cache::has($agency_global_setting_cache_name)) {
            $globalSetting = Cache::get($agency_global_setting_cache_name);
        }else{
            $globalSetting = $agency?GlobalSetting::where('agency_id', $agency->id)->first():null;
            Cache::put($agency_global_setting_cache_name, $globalSetting, now()->addDay());
        }   
        $typographySetting = $globalSetting ? json_decode($globalSetting->typography_setting) : null;
        $buttonSetting = $globalSetting ? json_decode($globalSetting->button_setting) : null;
        $colorSetting = $globalSetting ? json_decode($globalSetting->color_setting) : null;
        $scrollToTopSetting = $globalSetting ? json_decode($globalSetting->scroll_to_top_setting) : null;
        $this->bodyTextSize = $globalSetting && $typographySetting && $typographySetting->base_font && $typographySetting->base_font->font_size? $typographySetting->base_font->font_size->value . $typographySetting->base_font->font_size->unit : '18px';
        $this->bodyFontFamily = $globalSetting && $typographySetting && $typographySetting->base_font && $typographySetting->base_font->font_family ? $typographySetting->base_font->font_family->value : 'Inter, sans-serif';
        $this->headingFontFamily = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->font_family ? $typographySetting->heading_font->font_family->value : 'Inter, sans-serif';
        $this->h1Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h1 ? $typographySetting->heading_font->heading_type->h1->font_size->value . $typographySetting->heading_font->font->unit : '56px';
        $this->h2Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h2 ? $typographySetting->heading_font->heading_type->h2->font_size->value . $typographySetting->heading_font->font->unit : '48px';
        $this->h3Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h3 ? $typographySetting->heading_font->heading_type->h3->font_size->value . $typographySetting->heading_font->font->unit : '42px';
        $this->h4Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h4 ? $typographySetting->heading_font->heading_type->h4->font_size->value . $typographySetting->heading_font->font->unit : '36px';
        $this->h5Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h5 ? $typographySetting->heading_font->heading_type->h5->font_size->value . $typographySetting->heading_font->font->unit : '28px';
        $this->h6Size = $globalSetting && $typographySetting && $typographySetting->heading_font && $typographySetting->heading_font->heading_type && $typographySetting->heading_font->heading_type->h6 ? $typographySetting->heading_font->heading_type->h6->font_size->value . $typographySetting->heading_font->font->unit : '24px';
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
        $this->bodyColor = $globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->body_text->color) : '64, 73, 104';
        $this->headingColor = $globalSetting && $colorSetting ? $this->hexToRgb($colorSetting->heading->color) : '17, 19, 34';
        $this->isScrollToTopEnabled = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->enable_scroll_to_top ? ($scrollToTopSetting->enable_scroll_to_top ? 'true' : 'false') : 'false';
        $this->scrollToTopBgColor = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->bg_color ? $this->hexToRgb($scrollToTopSetting->bg_color->color) : '42, 133, 255';
        $this->scrollToTopSize = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->size ? $scrollToTopSetting->size->value . $scrollToTopSetting->size->unit : '20px';
        $this->scrollToTopRightOffset = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->right_offset ? $scrollToTopSetting->right_offset->value . $scrollToTopSetting->right_offset->unit : $this->getDefaultRightOffset();
        $this->scrollToTopBottomOffset = $globalSetting && $scrollToTopSetting && $scrollToTopSetting->bottom_offset ? $scrollToTopSetting->bottom_offset->value . $scrollToTopSetting->bottom_offset->unit : $this->getDefaultBottomOffset();
        
        // For body font
        if ($this->bodyFontFamily) {
            $bodyFontComponents = explode(',', $this->bodyFontFamily);
            $this->bodyFontFamily = $bodyFontComponents[0];
            $this->bodyFontLink = $this->getFontLink($bodyFontComponents, 'base');
        }

        // For heading font
        if ($this->headingFontFamily) {
            $headingFontComponents = explode(',', $this->headingFontFamily);
            $this->headingFontFamily = $headingFontComponents[0];
            // ommiting the redundant request for font link if the heading font is same as body font
            if($this->headingFontFamily !== $this->bodyFontFamily){
                $this->headingFontLink = $this->getFontLink($headingFontComponents, 'heading');
            } else{
                $this->headingFontLink = $this->bodyFontLink;
            }
        }
    }
    public function render()
    {
        return view('livewire.show-master');
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }

    private function getFontFamilyVariants($components) : string
    {
        $variants = "";
        for($i = 2; $i < count($components); $i++){
            $variants .= trim($components[$i], ' ');
            if ($i < count($components) - 1) {
                $variants .= ',';
            }
        }
        return $variants;
    }

    private function getFontLink($fontFamilyComponents, $fontType)
    {
        $fontFamilyOnly = $fontFamilyComponents[0];
        $fontFamilyLower =str_replace(' ', '-', strtolower($fontFamilyOnly));

        $domain = agency('domain');
        $cacheKey = $domain . '-' . $fontType . '-font';

        // Getting filepath from cache if present 
        if(Cache::has($cacheKey)){
            $filePath = Cache::get($cacheKey);
            return $this->getFormattedFilePath($filePath);
        }

        if ((File::exists(public_path('fonts/' . $domain))) && (File::exists(public_path('fonts/' . $domain . "/{$fontType}-$fontFamilyLower.css")))) {
            $filePath = 'fonts/' . $domain . "/{$fontType}-$fontFamilyLower.css";
            $formattedFilePath = $this->getFormattedFilePath($filePath);
            Cache::put($cacheKey, $formattedFilePath, now()->addDay());
            return $formattedFilePath;
        } else {
            $fontFamilyVariants = "";
            if (count($fontFamilyComponents) > 2) {
                $fontFamilyVariants = $this->getFontFamilyVariants($fontFamilyComponents);
            }
            $fontFamilyOnlyEncoded = str_replace(' ', '+', $fontFamilyOnly);
            return "https://fonts.googleapis.com/css?family={$fontFamilyOnlyEncoded}" . ($fontFamilyVariants ? ":" . str_replace(' ', '+', $fontFamilyVariants) : '') . "&display=swap";
        }
    }

    private function getFormattedFilePath($link)
    {
        return \App::environment('local') ? asset($link) : secure_asset($link);
    }

    /*
    * Get default values of scroll to top settings based on device type
    */
    private function getDefaultRightOffset()
    {
        if(Agent::isMobile()){
            return '20px';
        }else{
            return '40px';
        }
    }
    private function getDefaultBottomOffset()
    {
        if(Agent::isMobile()){
            return '80px';
        }else{
            return '40px';
        }
    }
}
