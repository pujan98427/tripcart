<?php

namespace App\Livewire;

use Livewire\Component;

class ActivitiesCommaSeparated extends Component
{
    public $activities = [];
    public $showMore = false;
    public $seoActivitySlug = null;

    public function render()
    {
        return view('components.activities-comma-separated');
    }

    public function setShowMore($value)
    {
        $this->showMore = $value;
    }
}
