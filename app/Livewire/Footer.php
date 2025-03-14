<?php

namespace App\Livewire;

use App\Models\Feature;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use Livewire\Component;
class Footer extends Component
{
    public $pageToRender="footer_default";
    public $copyrightMessage = 'Copyright © 2024-2025';
    public $paymentGateways = [];
    public $showPaymentGateways = true;
    public $style_settings = null;
    public $textColor = '74, 85, 120';
    public $location;
    public $is_white_label_enabled = false;
    public function mount(): void
    {
        $agency = agency();
            $userPageBlock = $agency ? UserPageBlock::query()
                ->with('blockLayout')
                ->where('agency_id', $agency->id)
                ->whereHas('blockLayout', function ($query) {
                    $query->where('identifier','like', 'footer%');
                })
                ->first() : null;

        $feature = Feature::filterByAgency()
            ->where('is_white_label_enabled', true)
            ->exists();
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
        $this->textColor = $this->style_settings ? $this->hexToRgb($this->style_settings[0]->value) : '74, 85, 120';
        $this->location = $agency->title;
        $this->is_white_label_enabled = is_object($feature) && isset($feature->is_white_label_enabled) ? $feature->is_white_label_enabled : false;
    }

    public function render()
    {
        return Blade::render('builder.' . $this->pageToRender,
            [
                'textColor' => $this->textColor,
                'paymentGateways' => $this->paymentGateways,
                'showPaymentGateways' => $this->showPaymentGateways,
                'copyrightMessage'=>$this->copyrightMessage,
                'style_settings'=>$this->style_settings,
                'location'=>$this->location,
                'is_white_label_enabled'=>$this->is_white_label_enabled
            ]);
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
}
