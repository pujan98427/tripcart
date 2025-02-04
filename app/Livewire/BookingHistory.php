<?php

namespace App\Livewire;

use Livewire\Component;

class BookingHistory extends Component
{
    public $bookings = [];
    public function mount($bookings)
    {
        $this->bookings = $bookings;
    }
    public function render()
    {
        return view('livewire.booking-history');
    }
}
