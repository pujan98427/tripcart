<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;

class TravellerDetail extends Component
{
    public $primary_category;
    public $group_travellers = [];

    public array $travellers = [];

    public function mount($primary_category)
    {
        $this->primary_category = $primary_category;
    }

    public function render()
    {
        return view('livewire.traveller-detail');
    }

    #[On('update-traveller-specified-count')]
    public function updateTravellerSpecifiedCount($category): void
    {
        array_push($this->travellers, $category);
        asort($this->travellers);
    }
}
