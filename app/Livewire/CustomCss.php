<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;
use Illuminate\Support\Facades\Cache;
class CustomCss extends Component
{
    public $customCss;

    public function mount()
    {
        $agency = agency();
        $agency_feature_cache_name = "agency_feature_{$agency->id}";
        if (Cache::has($agency_feature_cache_name)) {
            $feature = Cache::get($agency_feature_cache_name);
        }else{
            $feature = $agency ? Feature::where('agency_id', $agency->id)->first() : null;
            Cache::put($agency_feature_cache_name, $feature, now()->addDay());
        }   
        $this->customCss = $agency && $feature && $feature->is_custom_css_enabled && $feature->custom_css ? json_decode($feature->custom_css) : null;
    }
    public function render()
    {
        return view('livewire.custom-css');
    }
}
