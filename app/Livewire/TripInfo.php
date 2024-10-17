<?php

namespace App\Livewire;

use Livewire\Component;

class TripInfo extends Component
{
    public $tripInfos;
    public $tripType;

    public function mount($tripInfos, $tripType): void
    {
        if ($tripInfos->count()>0) {
            $this->tripInfos = $tripInfos->filter(function($info) {
                if($info && array_key_exists('value', $info)) {
                    return $info['value'];
                }
            })->toArray();
        }
        $this->tripType = $tripType;
    }
    public function render()
    {
        return view('livewire.trip-info');
    }
}
