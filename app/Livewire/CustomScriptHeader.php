<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomScriptHeader extends Component
{

    public $customScriptHeader;

    public function mount()
    {
        $agency = agency();
        $feature = $agency ? Feature::where('agency_id', $agency->id)->first() : null;
        $this->customScriptHeader = $agency && $feature && $feature->is_custom_script_enabled && $feature->custom_scripts_header ? json_decode($feature->custom_scripts_header) : null;
    }
    
    public function render()
    {
        return view('livewire.custom-script-header');
    }
}