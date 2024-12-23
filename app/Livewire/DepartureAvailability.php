<?php

namespace App\Livewire;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;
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
        if ($agency = agency()) {
            $translations = Cache::get('agencyTranslations_' . $agency->id);
        }else{
            $translations = Translation::pluck('english','keywords')->toArray();
        }
        foreach ($this->dates['selectors'] as &$selector) {
            $date_explode = explode(' ', $selector['label']);
            $selector['translated_label'] = $translations[$date_explode[0]] . ' ' . $date_explode[1];
        }
        unset($selector);
        foreach ($this->dates['dates'] as &$date_blocks) {
            foreach ($date_blocks as &$date_block) {
                $date_block['translated_start_day'] = $translations[$date_block['start']['day']];
                $date_explode = explode(' ', $date_block['start']['date']);
                $date_block['translated_start_date'] = $date_explode[0].' '.$translations[$date_explode[1]].' '.$date_explode[2];
                $date_block['translated_end_day'] = $translations[$date_block['end']['day']];
                $date_explode = explode(' ', $date_block['end']['date']);
                $date_block['translated_end_date'] = $date_explode[0].' '.$translations[$date_explode[1]].' '.$date_explode[2];
            }
        }
        unset($date_block);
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
