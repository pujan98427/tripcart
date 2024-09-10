<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class Accommodation extends Component
{
    public mixed $tripRooms = [];
    public string $currency = '';
    public int $travellerCount = 0;
    public string $validationError = '';

    /**
     * Mount the component with initial data.
     *
     * @param Collection $tripRooms
     * @param string $currency
     * @return void
     */
    public function mount(Collection $tripRooms, string $currency): void
    {
        // Convert collection to array and add quantity = 0 to all trip rooms
        $this->tripRooms = $tripRooms->map(function ($tripRoom) {
            $tripRoom['quantity'] = 0;
            return $tripRoom;
        })->toArray();

        $this->currency = $currency;
    }

    /**
     * Update the traveller count and reset room quantities.
     *
     * @param int $total
     * @return void
     */
    #[On('update-total-traveller')]
    public function updateTravellerCount(int $total): void
    {
        // Make all trip rooms quantity = 0
        $this->tripRooms = array_map(function ($tripRoom) {
            $tripRoom['quantity'] = 0;
            return $tripRoom;
        }, $this->tripRooms);

        $this->travellerCount = $total;
    }

    /**
     * Update the quantity of a specific room.
     *
     * @param int $index
     * @param int $value
     * @return void
     */
    public function updateRoomQuantity(int $index, int $value): void
    {
//        $this->tripRooms[$index]['quantity'] = $value;
        $this->validateQuantities();
    }

    /**
     * Validate the total quantities of rooms.
     *
     * @return void
     */
    private function validateQuantities(): void
    {
        $totalQuantity = $this->getTotalQuantity();

        if ($totalQuantity != $this->travellerCount && $totalQuantity != 0) {
            $this->validationError = 'The selected rooms capacity does not match the number of travellers. Please adjust the quantities to fit within the allowed number of travellers.';
        } else {
            $this->dispatch('update-total-rooms', $this->tripRooms);
            $this->validationError = '';
        }
    }

    /**
     * Render the component view.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.accommodation');
    }

    /**
     * Calculate the total quantity of guests.
     *
     * @return int
     */
    private function getTotalQuantity(): int
    {
        $totalQuantity = 0;
        foreach ($this->tripRooms as $tripRoom) {
            $totalQuantity += $tripRoom['no_of_guests'] * $tripRoom['quantity'];
        }
        return $totalQuantity;
    }
}
