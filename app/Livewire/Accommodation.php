<?php

namespace App\Livewire;

use App\Models\GlobalRoomSetting;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;

class Accommodation extends Component
{
    public mixed $tripRooms = [];
    public $oldData = [];
    public string $currency = '';
    public int $travellerCount = 1;

    /**
     * Mount the component with initial data.
     *
     * @param Collection $tripRooms
     * @param string $currency
     * @return void
     */
    public function mount(Collection $tripRooms, string $currency, $oldData): void
    {
        $oldTripRooms = collect($oldData['trip_rooms'] ?? []);

        // Convert collection to array and add quantity = 0 to all trip rooms
        $this->tripRooms = $tripRooms->map(function ($tripRoom) use ($oldTripRooms) {
            $tripRoom['quantity'] = 0;
            if (count($oldTripRooms)){
                $oldTripRoom = $oldTripRooms->where('global', $tripRoom->globalRoomSetting->slug)->first();
                $tripRoom["quantity"] = $oldTripRoom["quantity"] ?? 0;
            }
            $tripRoom['enabled']  = true;
            return $tripRoom;
        })->toArray();

        if (count($oldData)){
            $this->travellerCount = count($oldData['person']) ?? 1;
        }

        $this->currency = $currency;
        $this->oldData = $oldData;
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
            $tripRoom['validation_error_message'] = '';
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
     * @param $index
     * @return void
     */
    private function validateQuantities($index): void
    {
        $totalSelectedRoomCapacity = $this->getTotalSelectedRoomCapacity();
        $currentSelectedRoomCapacity = $this->tripRooms[$index]['no_of_guests'];
        $alreadySelectedRoomCapacity = $totalSelectedRoomCapacity - $currentSelectedRoomCapacity;
        logger("KKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKKK");
        logger($totalSelectedRoomCapacity. $currentSelectedRoomCapacity. $alreadySelectedRoomCapacity);
        logger($this->tripRooms[$index]['no_of_guests'] . $this->travellerCount);
        logger($this->tripRooms);
//        make all validation_error_message empty
        $this->tripRooms = array_map(function ($tripRoom) {
            $tripRoom['validation_error_message'] = '';
            return $tripRoom;
        }, $this->tripRooms);

        if ($this->travellerCount == $alreadySelectedRoomCapacity){
            $this->tripRooms[$index]['validation_error_message'] = 'You have already selected rooms for all the travellers.';
            $this->tripRooms[$index]['quantity'] = max($this->tripRooms[$index]['quantity'] - 1, 0); // decrement the quantity
            return;
        }

        if ($this->tripRooms[$index]['no_of_guests'] > $this->travellerCount) {
            $this->tripRooms[$index]['validation_error_message'] = 'This room needs ' . $this->tripRooms[$index]['no_of_guests'] . ' travellers. Please add ' . $this->tripRooms[$index]['no_of_guests'] . ' travellers or choose another room.';
            $this->tripRooms[$index]['quantity'] = max($this->tripRooms[$index]['quantity'] - 1, 0);
            return;
        }

        if (($this->tripRooms[$index]['no_of_guests'] > ($this->travellerCount + $currentSelectedRoomCapacity - $totalSelectedRoomCapacity))){
            $this->tripRooms[$index]['validation_error_message'] = 'You can not select more number of this room as you have already selected rooms with total capacity of ' . $alreadySelectedRoomCapacity . ' travellers. Please choose another room.';
            $this->tripRooms[$index]['quantity'] = max($this->tripRooms[$index]['quantity'] - 1, 0);
            return;
        }
logger("FFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFFF");
        logger($this->tripRooms);

        // disable rooms with capacity greater than the number of nomads Traveller
//        $this->tripRooms = array_map(function ($tripRoom) use ($totalSelectedRoomCapacity, $index) {
//            $nomadTraveller = $this->travellerCount - $totalSelectedRoomCapacity;
//            if ($tripRoom != $this->tripRooms[$index]) {
//                $tripRoom['enabled'] = $tripRoom['no_of_guests'] <= $nomadTraveller;
//            }
//            return $tripRoom;
//        }, $this->tripRooms);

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
