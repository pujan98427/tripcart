<?php

namespace App\Livewire;

use Livewire\Component;

class SearchListGallery extends Component
{
    public $galleries = [];
    public $userId = [];
    public $tripId = [];

    public function render()
    {
        $this->dispatch('contentChanged');
        return view('components.search-list-gallery');
    }
}
