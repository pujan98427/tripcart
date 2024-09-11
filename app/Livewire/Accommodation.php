<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class Accommodation extends Component
{
    public mixed $tripRooms = [];
    public string $currency = '';
    public int $travellerCount = 1;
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
            $tripRoom['enabled']  = true;
            return $tripRoom;
        })->toArray();

        $this->currency = $currency;
    }

    /**
     * Update the traveller count and reset room quantities.
     *
     * @param  string  $type
     * @param  mixed|null  $id
     * @return void
     */
    #[On('update-traveller-count')]
    public function updateTravellerCount(string $type, mixed $id = null): void
    {
        // Make all trip rooms quantity = 0
        $this->tripRooms = array_map(function ($tripRoom) {
            $tripRoom['quantity'] = 0;
            $tripRoom['enabled']  = true;
            return $tripRoom;
        }, $this->tripRooms);

        if ($type === 'add') {
            $this->travellerCount++;
        } else {
            $this->travellerCount--;
        }
        $this->dispatch('update-total-rooms', $this->tripRooms);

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
        $this->validateQuantities($index);
    }

    /**
     * Validate the total quantities of rooms.
     *
     * @return void
     */
    private function validateQuantities($index): void
    {
        $selectedRoomCapacity = $this->getTotalSelectedRoomCapacity();

        if ($this->tripRooms[$index]['no_of_guests'] > $this->travellerCount) {
            $this->tripRooms[$index]['validation_error_message'] = 'This room needs ' . $this->tripRooms[$index]['no_of_guests'] . ' travellers. Please add ' . $this->tripRooms[$index]['no_of_guests'] . ' travellers or choose another room.';
            $this->tripRooms[$index]['quantity'] = 0;
            return;
        }

        // disable rooms with capacity greater than the number of nomads Traveller
        $this->tripRooms = array_map(function ($tripRoom) use ($selectedRoomCapacity) {
            $nomadTraveller = $this->travellerCount - $selectedRoomCapacity;
            $tripRoom['enabled'] = $tripRoom['no_of_guests'] <= $nomadTraveller;
            $tripRoom['validation_error_message'] = '';
            return $tripRoom;
        }, $this->tripRooms);

        $this->dispatch('update-total-rooms', $this->tripRooms);
    }

    /**
     * Calculate the total selected room capacity.
     *
     * @return int
     */
    private function getTotalSelectedRoomCapacity(): int
    {
        $totalQuantity = 0;
        foreach ($this->tripRooms as $tripRoom) {
            $totalQuantity += $tripRoom['no_of_guests'] * $tripRoom['quantity'];
        }
        return $totalQuantity;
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


}
