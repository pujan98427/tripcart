<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\UserPageBlock;
use Livewire\Component;

class Footer extends Component
{
    public $copyrightMessage = 'Copyright © 2024-2025';
    public $showPaymentGateways = true;
    public $style_settings = null;
    public $backgroundColor = 'rgb(16, 31, 55)';
    public $textColor = 'rgb(255, 255, 255)';

    public function mount(): void
    {
        $domain = request()->route('account');
        if ($domain) {
            $agency = Agency::where('domain', $domain)->first();
        }else{
            $url = request()->getHttpHost();
            $agency = Agency::where('custom_domain', "https://$url")->first();
        }
        //query to get userpageblock where user id is of auth user and blocklayout is of footer
        $userPageBlock = UserPageBlock::where('user_id', $agency->user_id)
            ->whereHas('blockLayout', function ($query) {
                $query->where('identifier','like', '%footer%');
            })
            ->first();

        $settings = $userPageBlock && $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $this->copyrightMessage = $layout_settings?$layout_settings[0]->value:null;
        //replace the {current_year} with the current year
        $this->copyrightMessage = str_replace('{current_year}', date('Y'), $this->copyrightMessage);
        $this->showPaymentGateways = $layout_settings?$layout_settings[1]->value:null;
        //convert background color from hex to rgb
        $this->backgroundColor = $style_settings?$this->hexToRgb($style_settings[0]->value):'rgb(48, 55, 79)';
        $this->textColor = $style_settings?$this->hexToRgb($style_settings[1]->value):'rgb(255, 255, 255)';
    }

    public function render()
    {
        return view('livewire.footer');
    }

    private function hexToRgb($hex): string
    {
        list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
        return "$r, $g, $b";
    }
}
