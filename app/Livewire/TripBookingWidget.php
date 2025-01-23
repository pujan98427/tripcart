<?php

namespace App\Livewire;

use Livewire\Component;

class TripBookingWidget extends Component
{
    public $inquiryFormInfo = [];
    public $pricing = [];
    public $currency = '';
    public $highlight = '';
    public $tripType = '';
    public $preview = false;
    public $index = 0;
    public $tripadvisor_reviews;
    public $google_reviews;
    public $trustpilot_reviews;
    public $review_count;
    public $rating_value;
    public $contact_number = '';
    public $contact_name = '';
    public $contact_desc = '';
    public $contact_img = '';
    public $contact_icon = '';

    public $isChooseDateButtonEnabled = false;

    public function mount(
        $tripType,
        $pricing,
        $currency,
        $highlight,
        $inquiryFormInfo,
        $isChooseDateButtonEnabled,
        $index,
        $tripadvisor_reviews,
        $google_reviews,
        $trustpilot_reviews,
        $review_count,
        $rating_value,
        $preview = false,
        $contact_number,
        $contact_name,
        $contact_desc,
        $contact_img,
        $contact_icon
    ): void {
        $this->isChooseDateButtonEnabled      = $isChooseDateButtonEnabled;
        $this->tripType                       = $tripType;
        $this->pricing                        = $pricing;
        $this->currency                       = $currency;
        $this->highlight                      = $highlight;
        $this->index                          = $index;
        $this->inquiryFormInfo                = $inquiryFormInfo;
        $this->tripadvisor_reviews            = $tripadvisor_reviews;
        $this->google_reviews                 = $google_reviews;
        $this->trustpilot_reviews             = $trustpilot_reviews;
        $this->review_count                   = $review_count;
        $this->preview                        = $preview;
        $this->rating_value                   = $rating_value ? round($rating_value, 1) : 0;
        if (($this->pricing['starting_price']) ?? false) {
            $this->pricing['discount_percentage'] = roundOff(($this->pricing['starting_price'] - $this->pricing['discount_price']) / $this->pricing['starting_price'] * 100);
        }
        $this->contact_number                 = $contact_number;
        $this->contact_name                   = $contact_name;
        $this->contact_desc                   = $contact_desc;
        $this->contact_img                    = $contact_img;
        $this->contact_icon                   = $contact_icon;
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
