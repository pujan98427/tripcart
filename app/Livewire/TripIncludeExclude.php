<?php

namespace App\Livewire;

use Livewire\Component;

class TripIncludeExclude extends Component
{
    public $includeExcludes = [];

    public $showInclude = false;
    public $showExclude = false;

    public function mount($includeExcludes): void
    {
        $this->includeExcludes = $includeExcludes;
        $this->showInclude = $this->hasItems(json_decode($this->includeExcludes['includes_list']));
        $this->showExclude = $this->hasItems(json_decode($this->includeExcludes['excludes_list']));
    }

    public function render()
    {
        return view('livewire.trip-include-exclude');
    }

    public function hasItems($list){
        $itemCount = $list && isset($list->blocks[0]) ? count($list->blocks[0]->data->items) : 0;
        return $itemCount > 0 ? true : false;
    }
}
