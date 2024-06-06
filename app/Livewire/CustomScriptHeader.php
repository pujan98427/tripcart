<?php

namespace App\Livewire;

use App\Models\Feature;
use Livewire\Component;

class CustomScriptHeader extends Component
{

    public $customScriptHeader;
    
    public function render()
    {
        $agency = agency();
        $this->customScriptHeader = $agency ? json_decode(Feature::where('agency_id', $agency->id)->first()->custom_scripts_header) : null;
        return view('livewire.custom-script-header');
    }
}