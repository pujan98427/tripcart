<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Cache;
use App\Models\GlobalSetting;
use Livewire\Component;

class ScrollToTop extends Component
{
    public $showScrollTop = false;

    public $scrollTopEnabled = true;
    
    public function isScrollTopEnabled(){
        $agency = agency();
        $agency_global_setting_cache_name = "agency_global_setting_{$agency->id}";
        if (Cache::has($agency_global_setting_cache_name)) {
            $globalSetting = Cache::get($agency_global_setting_cache_name);
        }else{
            $globalSetting = $agency ? GlobalSetting::where('agency_id', $agency->id)->first() : null;
            Cache::put($agency_global_setting_cache_name, $globalSetting, now()->addDay());
        }   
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
