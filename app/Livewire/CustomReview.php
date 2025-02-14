<?php

namespace App\Livewire;

use Livewire\Component;

class CustomReview extends Component
{
    public $selectedReviews =[];
    public $selectedReview ='';
    public function mount($selectedReviews=[])
    {
        $this->selectedReviews = $selectedReviews;
        $this->selectedReview = $this->selectedReviews? $this->selectedReviews[0] : '';
    }

    public function setSelectedReview($review): void
    {
        $this->selectedReview = $review;
    }

    public function render()
    {
        return view('livewire.custom-review');
    }
}
