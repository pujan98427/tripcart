<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomScriptFooter extends Component
{
    public $customScriptFooter;
    public function render()
    {
        $agency = agency();
        $feature = Feature::where('agency_id', $agency->id)->first();
        $this->customScriptFooter = $agency && $feature && $feature->is_custom_script_enabled && $feature->custom_scripts_footer ? json_decode($feature->custom_scripts_footer) : null;
        return view('livewire.custom-script-footer');
    }
}
