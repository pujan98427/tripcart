<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomScriptFooter extends Component
{
    public $customScriptFooter;

    public function mount()
    {
        $agency = agency();
        $feature = $agency ? Feature::where('agency_id', $agency->id)->first() : null;
        $this->customScriptFooter = $agency && $feature && $feature->is_custom_script_enabled && $feature->custom_scripts_footer ? json_decode($feature->custom_scripts_footer) : null;
    }
    
    public function render()
    {
        return view('livewire.custom-script-footer');
    }
}
