<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
class Footer extends Component
{
    public $pageToRender="footer_default";
    public $copyrightMessage = 'Copyright © 2024-2025';
    public $paymentGateways = [];
    public $showPaymentGateways = true;
    public $style_settings = null;
    public $backgroundColor = '16, 16, 17';
    public $textColor = '255, 255, 255';

    public function mount(): void
    {
        $agency = agency();
        $user_block_footer_cache_name = "user_block_footer_{$agency->id}";
        if (Cache::has($user_block_footer_cache_name)) {
            $userPageBlock = Cache::get($user_block_footer_cache_name);
        }else{
            $userPageBlock = $agency ? UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', 'footer%');
                })
                ->first() : null;
            Cache::put($user_block_footer_cache_name, $userPageBlock);
        }   
        $this->pageToRender = $userPageBlock? $userPageBlock->blockLayout->identifier:'footer_default';
        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $this->style_settings = $settings?$settings[1]->style_settings:null;
        $this->copyrightMessage = $layout_settings?$layout_settings[0]->value:null;
        //replace the {current_year} with the current year
        $this->copyrightMessage = str_replace('{current_year}', date('Y'), $this->copyrightMessage);
        $this->paymentGateways = agencyPaymentMethods();
        $this->showPaymentGateways = $layout_settings?$layout_settings[1]->value:false;
        //convert background color from hex to rgb
        $this->backgroundColor = $this->style_settings?$this->hexToRgb($this->style_settings[0]->value):'16, 16, 17';
        $this->textColor = $this->style_settings?$this->hexToRgb($this->style_settings[1]->value):'255, 255, 255';
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
            [
                'backgroundColor' => $this->backgroundColor,
                'textColor' => $this->textColor,
                'paymentGateways' => $this->paymentGateways,
                'showPaymentGateways' => $this->showPaymentGateways,
                'copyrightMessage'=>$this->copyrightMessage,
                'style_settings'=>$this->style_settings
            ]);
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
}
