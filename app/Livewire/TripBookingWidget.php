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
    public $whatsapp_info;
    public $priceCategories;
    public $show_custom_booking_link = false;
    public $custom_booking_link;
    public $booking_button_label;
    public $selectedInquiryButton;
    public $inquiryButtonLinkNewTab;
    public $buttonLink;
    public $packages;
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
        $contact_numbers,
        $priceCategories,
        $customBookingLink = null,
        $booking_button_label = null,
        $selectedInquiryButton = null,
        $inquiryButtonLinkNewTab = null,
        $buttonLink = null,
        $packages = null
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
        $this->priceCategories                = $priceCategories;
        $this->booking_button_label           = $booking_button_label;
        $this->selectedInquiryButton          = $selectedInquiryButton;
        $this->inquiryButtonLinkNewTab        = $inquiryButtonLinkNewTab;
        $this->buttonLink                     = $buttonLink;
        $this->packages                       = $packages;
        if (($this->pricing['starting_price']) ?? false) {
            $this->pricing['discount_percentage'] = roundOff(($this->pricing['starting_price'] - $this->pricing['discount_price']) / $this->pricing['starting_price'] * 100);
        }
        $this->whatsapp_info = $contact_numbers->where('type', 'whatsapp')->first();
        if ($this->whatsapp_info) {
            $this->whatsapp_info->whatsapp_link = 'https://api.whatsapp.com/send?phone=' . str_replace(['+', '-'], '', $this->whatsapp_info->number) . ($this->whatsapp_info->initial_message ? '&text=' . $this->whatsapp_info->initial_message : '');
        }
        if ($customBookingLink) {
            $this->show_custom_booking_link = true;
            $this->custom_booking_link = $customBookingLink;
        }
    }

    public function render()
    {
        return view('livewire.trip-booking-widget');
    }
}
