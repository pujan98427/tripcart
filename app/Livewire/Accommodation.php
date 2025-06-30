<?php

namespace App\Livewire;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\Redis\Client\RedisService;

class Accommodation extends Component
{
    public mixed $tripRooms = [];
    public array $travellers = [];
    public array $tripRoomQuantities = [];
    public array $tripTravellerQuantities = [];
    public $oldData = [];
    public string $currency = '';
    public int $travellerCount = 1;
    public int $nomadTraveller = 1;
    public mixed $selectedRoomIndex = null;
    public bool $showAccommodationDetail = true;
    public $categories;

    /**
     * Mount the component with initial data.
     *
     * @param  Collection  $tripRooms
     * @param  string  $currency
     * @param $oldData
     * @return void
     */
    public function mount(Collection $tripRooms, string $currency, $oldData, Collection $categories): void
    {
        $this->categories = $categories;
        $oldTripRooms = collect($oldData['trip_rooms'] ?? []);
        $redisService = new RedisService();
        $translations = $redisService->get('translations');
        if (empty($translations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
                $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                    $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                }])->get();
                $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                    // Check if agencyTranslations exists and has a translated_value
                    $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                    // Use translated_value if present, otherwise fallback to the keyword
                    return [$translation->keywords => $translatedValue ?? $translation->keywords];
                })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english', 'keywords')->toArray();
            }
            $redisService->set('translations', $agencyTranslations);
            $translations = $redisService->get('translations');
            $this->showAccommodationDetail = true;
        }

        // Convert collection to array and add quantity = 0 to all trip rooms
        $this->tripRooms = $tripRooms->map(function ($tripRoom) use ($oldTripRooms) {
            $tripRoom['quantity']            = 0;
            $tripRoom['price']               = $tripRoom['price'] ?? 0;
            $tripRoom['price_per_traveller'] = ($tripRoom['price'] / $tripRoom['no_of_guests']);
            $tripRoom['travellers_count']    = 0;
            if (count($oldTripRooms)) {
                $oldTripRoom                  = $oldTripRooms->where('global', $tripRoom->globalRoomSetting->slug)->first();
                $tripRoom["quantity"]         = $oldTripRoom["quantity"] ?? 0;
                $tripRoom["travellers_count"] = $oldTripRoom["travellers_count"] ?? 0;
            }
            $tripRoom['enabled'] = true;
            return $tripRoom;
        })->toArray();

        if (count($oldData)) {
            $this->travellerCount = count($oldData['person']) ?? 1;
            $this->nomadTraveller = 0;
        }else{
            $this->travellerCount = 0;
            $categoriesRequiringAccommodation = $categories->where('accommodation', true);
            $categoriesRequiringAccommodation->each(fn($category) => $this->travellerCount += $category->counter);
            $this->nomadTraveller = $this->travellerCount;
        }

        $this->travellers = [
            0 => '0 ' . $translations['Traveler'],
            1 => '1 ' . $translations['Traveler'],
        ];

        for ($i = 2; $i <= $this->travellerCount; $i++) {
            $this->travellers[$i] = $i . ' ' . $translations['Travelers'];
        }

        $this->currency = $currency;
        $this->oldData  = $oldData;
    }

    public function toggleAccommodationDetail($index)
    {
        $this->showAccommodationDetail = false;
        $this->selectedRoomIndex = $index;
        $desc = $this->tripRooms[$index]['global_room_setting']['long_description'] ?? '';
        $this->dispatch('accommodationDetailToggleEvent', $desc);
        $this->showAccommodationDetail = true;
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
        $category = $this->categories->where('id', $id)->first();
        if (!$category->accommodation) {
            return;
        }
        $redisService = new RedisService();
        $translations = $redisService->get('translations');
        if (empty($translations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
                $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                    $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                }])->get();
                $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                    // Check if agencyTranslations exists and has a translated_value
                    $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                    // Use translated_value if present, otherwise fallback to the keyword
                    return [$translation->keywords => $translatedValue ?? $translation->keywords];
                })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english', 'keywords')->toArray();
            }
            $redisService->set('translations', $agencyTranslations);
            $translations = $redisService->get('translations');
        }
        $this->tripRooms = array_map(function ($tripRoom) {
            $tripRoom['quantity']                 = 0;
            $tripRoom['travellers_count']         = 0;
            $tripRoom['enabled']                  = true;
            $tripRoom['validation_error_message'] = '';
            return $tripRoom;
        }, $this->tripRooms);

        $this->travellers = [
            0 => '0 ' . $translations['Traveler'],
            1 => '1 ' . $translations['Traveler'],
        ];

        if ($type === 'add') {
            $this->travellerCount++;
        } else {
            $this->travellerCount--;
        }

        for ($i = 2; $i <= $this->travellerCount; $i++) {
            $this->travellers[$i] = $i . ' ' . $translations['Travelers'];
        }

        $this->nomadTraveller = $this->travellerCount;

        $this->dispatch('update-total-rooms', $this->tripRooms, $this->nomadTraveller);
    }

    /**
     * Update the quantity of a specific room.
     *
     * @param  int  $index
     * @param  mixed  $travellerCount
     * @return void
     */
    public function updateRoomQuantity(int $index, mixed $travellerCount): void
    {
        if (!is_numeric($travellerCount)) {
            $this->tripRooms[$index]['validation_error_message'] = 'Please enter a valid number.';
            return;
        }

        $this->validateQuantities($index, $travellerCount);
    }

    /**
     * Validate the total quantities of rooms.
     *
     * @param $index
     * @param $value
     * @return void
     */
    private function validateQuantities($index, $travellerCount): void
    {
        // Store the previous value of quantity
        $previousQuantity                    = $this->tripRoomQuantities[$index] ?? 0;
        $previousTravelerCount               = $this->tripTravellerQuantities[$index] ?? 0;
        $roomCapacity = $this->tripRooms[$index]['no_of_guests'];
        if ($this->tripRooms[$index]["price"] == 0) {
            $roomCount                           = ceil($travellerCount / $roomCapacity);
            $this->tripRooms[$index]['quantity'] = $roomCount;
        } else {
            try {
                $roomCount                           = ($travellerCount % $roomCapacity) == 0 ? $travellerCount / $roomCapacity : throw new \Exception('Invalid traveller count');
                $this->tripRooms[$index]['quantity'] = $roomCount;
            } catch (\Exception $e) {
                $this->tripRooms[$index]['validation_error_message'] = 'This accommodation needs ' . $roomCapacity . ' travellers. Please add ' . $roomCapacity . ' travellers or choose another accommodation option.';
                $this->tripRooms[$index]['quantity']                 = $previousQuantity; // revert to previous value
                $this->tripRooms[$index]['travellers_count']         = $previousTravelerCount; // revert to previous value
                return;
            }
        }

        $this->tripRooms[$index]['travellers_count'] = $travellerCount;
        $totalSelectedRoomCapacity           = $this->getTotalSelectedRoomCapacity();

        $this->nomadTraveller      = $this->travellerCount - $totalSelectedRoomCapacity;

        //        make all validation_error_message empty
        $this->tripRooms = array_map(function ($tripRoom) {
            $tripRoom['validation_error_message'] = '';
            return $tripRoom;
        }, $this->tripRooms);


        $this->tripRoomQuantities[$index]      = $roomCount;
        $this->tripTravellerQuantities[$index] = $travellerCount;
        $this->dispatch('update-total-rooms', $this->tripRooms, $this->nomadTraveller);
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
            if ($tripRoom['price'] == 0) {
                $totalQuantity += $tripRoom['travellers_count'];
            } else {
                $totalQuantity += $tripRoom['no_of_guests'] * $tripRoom['quantity'];
            }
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
