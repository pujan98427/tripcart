<?php

namespace App\Livewire;

use Livewire\Component;

class CustomBookingLink extends Component
{
    public $parentClass;
    public $anchorClass;
    public $custom_booking_link;
    public $translations;
    public $show_custom_booking_link;
    public function mount($parentClass = '', $anchorClass = '', $custom_booking_link = null, $translations = [], $show_custom_booking_link = false)
    {
        $this->parentClass = $parentClass;
        $this->anchorClass = $anchorClass;
        $this->custom_booking_link = $custom_booking_link;
        $this->translations = $translations;
        $this->show_custom_booking_link = $show_custom_booking_link;
    }
    
    public function render()
    {
        return view('livewire.custom-booking-link');
    }
}
