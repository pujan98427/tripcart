<?php

namespace App\Livewire;

use Livewire\Component;

class Accommodation extends Component
{
    public $tripRooms = [];
    public $currency = '';
    public $travellerCount = 0;
    public function mount($tripRooms, $currency)
    {
        $this->tripRooms = $tripRooms;
        $this->currency = $currency;
    }

    public function render()
    {
        return view('livewire.accommodation');
    }

    #[On('update-traveller-count')]
    public function updateTravelerCount(int $id, string $type = 'add'): void
    {
        if ($type === 'add') {
            $this->travellerCount += 1;
            return;
        }

        if ($this->travellerDetail[$id] > 0) {
            $this->travellerCount -= 1;
        }
    }
}
