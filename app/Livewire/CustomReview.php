<?php

namespace App\Livewire;

use Livewire\Component;

class CustomReview extends Component
{
    public $selectedReview =[];

    public function mount($selectedReview)
    {
        $this->selectedReview = $selectedReview;
    }

    public function render()
    {
        return view('livewire.custom-review');
    }
}
