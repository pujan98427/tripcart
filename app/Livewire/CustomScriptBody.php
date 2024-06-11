<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomScriptBody extends Component
{
    public $customScriptBody;
    public function render()
    {
        $agency = agency();
        $feature = Feature::where('agency_id', $agency->id)->first();
        $this->customScriptBody = $agency && $feature && $feature->is_custom_script_enabled && $feature->custom_scripts_body ? json_decode($feature->custom_scripts_body) : null;
        return view('livewire.custom-script-body');
    }
}
