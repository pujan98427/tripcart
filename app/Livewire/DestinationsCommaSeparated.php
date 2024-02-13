<?php

namespace App\Livewire;

use Livewire\Component;

class DestinationsCommaSeparated extends Component
{
    public $destinations = [];
    public $showMore = false;
    public $seoDestinationSlug = null;

    public function render()
    {
        return view('components.destinations-comma-separated');
    }

    public function setShowMore($value)
    {
        $this->showMore = $value;
    }
}
