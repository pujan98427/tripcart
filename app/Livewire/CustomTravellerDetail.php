<?php

namespace App\Livewire;

use Livewire\Component;

class CustomTravellerDetail extends Component
{
    public $type = '';
    public $detail = '';
    public function mount($type, $detail)
    {
        $this->type =  $type;
        $detail =  json_decode($detail);
        if ($detail) {
            $detail->traveler_size = 1;
            if(isset($detail->payment_type)){
                if ($detail->payment_type == 0) {
                    $detail->rate = floor($detail->price / $detail->max_travelers * 100) / 100;
                    $detail->traveler_size = $detail->max_travelers;
                } else if ($detail->payment_type == 1) {
                    $detail->rate = $detail->price;
                    $detail->traveler_size = 1;
                }
            }
        }
        $this->detail = $detail;
    }
    public function render()
    {
        return view('livewire.custom-traveller-detail');
    }
}
