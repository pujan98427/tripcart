<?php

namespace App\Livewire;

use Livewire\Component;

class TripIncludeExclude extends Component
{
    public $includeExcludes = [];

    public function mount($includeExcludes): void
    {
        $this->includeExcludes = $includeExcludes;
    }

    public function render()
    {
        return view('livewire.trip-include-exclude');
    }
}
