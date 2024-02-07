<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class TripSummary extends Component
{
    public $trip = [];

    public $tripDates = [];

    public $totalNumberOfTraveler = 0;

    public function mount($trip, $tripDates): void
    {
        $this->trip = $trip;
        $this->tripDates = $tripDates;
    }

    #[On('update-traveller-count')]
    public function updateTravelerCount(string $type = 'add'): void
    {
        if ($type === 'add') {
            $this->totalNumberOfTraveler += 1;

            return;
        }

        if ($this->totalNumberOfTraveler > 0) {
            $this->totalNumberOfTraveler -= 1;
        }
    }

    public function render(): \Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\Foundation\Application
    {
        return view('livewire.trip-summary');
    }
}
