<?php

namespace App\Livewire;

use App\Models\Agency;
use App\Models\GlobalSetting;
use Livewire\Component;

class ScrollToTop extends Component
{
    public $showScrollTop = false;

    public $scrollTopEnabled = true;
    
    public function isScrollTopEnabled(){
        $domain = request()->route('account');
        if ($domain) {
            $agency = Agency::where('domain', $domain)->first();
        }else{
            $url = request()->getHttpHost();
            $agency = Agency::where('custom_domain', "https://$url")->first();
        }
        $globalSetting = GlobalSetting::where('agency_id', $agency->id)->first();
        $scrollToTopSetting = $globalSetting && $globalSetting->scroll_to_top_setting ? json_decode($globalSetting->scroll_to_top_setting) : null;
        $this->scrollTopEnabled = $globalSetting && $scrollToTopSetting ? $scrollToTopSetting->enable_scroll_to_top->value : true;
    }

    public function mount(){
        $this->isScrollTopEnabled();
    }
    protected $listeners = ['checkScrollPosition'];

    public function checkScrollPosition($scrollY)
    {
        $this->showScrollTop = $scrollY > 300;
    }

    public function scrollToTop()
    {
        $this->emit('scrollToTop');
    }

    public function render()
    {
        return view('livewire.scroll-to-top');
    }
}
