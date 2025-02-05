<?php

namespace App\Livewire;

use App\Services\Redis\Client\RedisService;
use Carbon\Carbon;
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
        if ($detail && isset($detail->payment_type)) {
            if ($detail->payment_type == 0) {
                $detail->rate = floor($detail->price / $detail->max_travelers * 100) / 100;
                $detail->traveler_size = $detail->max_travelers;
            } else if ($detail->payment_type == 1) {
                $detail->rate = $detail->price;
                $detail->traveler_size = 1;
            }
            if($detail->start_at && $detail->end_at){
                $startDate = Carbon::parse($detail->start_at);
                $endDate = Carbon::parse($detail->end_at);
                $detail->duration = $startDate->diffInDays($endDate)+1;
            }else{
                $detail->duration = '';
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
