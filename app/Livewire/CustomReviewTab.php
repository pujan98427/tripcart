<?php

namespace App\Livewire;

use Livewire\Component;

class CustomReviewTab extends Component
{
    public $selectedReviews = [];

    public function mount($selectedReviews)
    {
        $this->selectedReviews = $selectedReviews;
    }

    public function render()
    {
        return view('livewire.custom-review-tab');
    }
}
