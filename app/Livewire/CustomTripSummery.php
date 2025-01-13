<?php

namespace App\Livewire;

use App\Services\Redis\Client\RedisService;
use Livewire\Component;

class CustomTripSummery extends Component
{
    public $type = '';
    public $detail = '';
    public $currency = '';
    public function mount($type, $detail)
    {
        $this->type =  $type;
        $detail =  json_decode($detail);
        if ($detail) {
            if ($detail->payment_type == 0) {
                $detail->rate = $detail->price / $detail->max_travelers;
                $detail->traveler_size = $detail->max_travelers;
            } else if ($detail->payment_type == 1) {
                $detail->rate = $detail->price;
                $detail->traveler_size = 1;
            }
        }
        $this->detail = $detail;
        $redisService = new RedisService;
        $this->currency = $redisService->get('currency');
    }

    public function render()
    {
        return view('livewire.custom-trip-summery');
    }
}
