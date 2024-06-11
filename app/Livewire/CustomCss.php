<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomCss extends Component
{
    public $customCss;
    public function render()
    {
        $agency = agency();
        $feature = Feature::where('agency_id', $agency->id)->first();
        $this->customCss = $agency && $feature && $feature->is_custom_css_enabled && $feature->custom_css ? json_decode($feature->custom_css) : null;
        return view('livewire.custom-css');
    }
}
