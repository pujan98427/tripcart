<?php

namespace App\Livewire;

use Livewire\Component;

class DepartureAvailability extends Component
{
    public $dates = [];
    public $pricing = [];
    public $groupDiscounts = [];
    public $cutOfTime = 0;
    public $cutOfUnit = 'day';
    public $prevIndex = null;
    public $selectedIndex = 0;
    public $bookingCardClass = 'hidden';
    public $bookingButtonSelfClass = 'block';
    public $isDataLoading = false;
    public $isPreview = false;
    public $currency = '';
    public $inquiryFormInfo = [];
    public $soldOutFormInfo = [];

    public function mount($pricing, $dates, $currency, $groupDiscounts, $cutOfTime, $cutOfUnit, $isPreview, $inquiryFormInfo, $soldOutFormInfo)
    {
        $this->pricing = $pricing;
        $this->dates = $dates;
        $this->currency = $currency;
        $this->groupDiscounts = $groupDiscounts;
        $this->cutOfTime = $cutOfTime;
        $this->cutOfUnit = $cutOfUnit;
        $this->isPreview = $isPreview;
        $this->inquiryFormInfo = $inquiryFormInfo;
        $this->soldOutFormInfo = $soldOutFormInfo;
    }

    public function toggleHandler($index): void
    {
        $this->dates['selectors'][$this->selectedIndex]['current'] = false;
        $this->prevIndex = $this->selectedIndex;
        $this->dates['selectors'][$index]['current'] = true;
        $this->selectedIndex = $index;
        $this->toggleBookingCards(true);
    }
    public function selectHandler()
    {
        // You can access the selected index using $this->selectedIndex and the $this->prevIndex is the previous index of the selected date
        if($this->prevIndex){
            $this->dates['selectors'][$this->prevIndex]['current'] = false;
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
