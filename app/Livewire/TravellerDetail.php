<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Attributes\On;

class TravellerDetail extends Component
{
    public $primary_category;
    public $detailGroup = [];
    public $group_travellers=[];

    public function mount($primary_category)
    {
        $this->primary_category = $primary_category;
    }
    public function render()
    {
        return view('livewire.traveller-detail');
    }

    #[On('update-traveller-specified-count')]
    public function updateTravellerSpecifiedCount($travellerCount, $category): void
    {
        $this->detailGroup[$category] = $travellerCount;
    }

    #[On('save-traveller-details')]
    public function saveTravellersDetails(): void
    {
        foreach ($this->group_travellers as $grp) {
            Log::info($grp);
        }
    }
}
