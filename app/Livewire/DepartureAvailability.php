<?php

namespace App\Livewire;

use Livewire\Component;

class DepartureAvailability extends Component
{
    public $dates = [];
    public $groupDiscounts = [];
    public $selectedIndex = 0;
    public $bookingCardClass = 'hidden';
    public $bookingButtonSelfClass = 'block';
    public $currency = '';

    public function mount($dates, $currency,$groupDiscounts): void
    {
        $this->dates = $dates;
        $this->$currency = $currency;
        $this->$groupDiscounts = $groupDiscounts;
    }

    public function toggleHandler($index): void
    {
        foreach ($this->dates['selectors'] as $i => $item) {
            $this->dates['selectors'][$i]['current'] = false;
        }
        $this->dates['selectors'][$index]['current'] = true;
        $this->selectedIndex = $index;
        $this->toggleBookingCards(true);
    }
    public function selectHandler()
    {
        // You can access the selected index using $this->selectedIndex
        foreach ($this->dates['selectors'] as $i => $item) {
            $this->dates['selectors'][$i]['current'] = false;
        }
        $this->dates['selectors'][$this->selectedIndex]['current'] = true;
        $this->toggleBookingCards(true);
    }

    public function toggleBookingCards(bool $reverse = false): void
    {
        if (!$reverse) {
            $this->bookingCardClass = 'block';
            $this->bookingButtonSelfClass = 'hidden';
            return;
        }
        $this->bookingCardClass = 'hidden';
        $this->bookingButtonSelfClass = 'block';
    }

    public function render()
    {
        return view('livewire.departure-availability');
    }
}
