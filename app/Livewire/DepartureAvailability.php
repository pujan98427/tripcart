<?php

namespace App\Livewire;

use App\Models\Translation;
use App\Services\Redis\Client\RedisService;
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
    public $groupSizeTitles = [];
    public $show_custom_booking_link = false;
    public $custom_booking_link;
    public $tripPackages = [];
    public $isTripMultiPackage = false;
    public $multiPackagePricing = [];
    public function mount($pricing, $dates, $currency, $groupDiscounts, $cutOfTime, $cutOfUnit, $isPreview, $inquiryFormInfo, $soldOutFormInfo, $groupSizeTitles, $customBookingLink = null, $tripPackages, $multiPackagePricing)
    {
        $this->pricing         = $pricing;
        $this->dates           = $dates;
        $this->currency        = formatCurrency();
        $this->groupDiscounts  = $groupDiscounts;
        $this->cutOfTime       = $cutOfTime;
        $this->cutOfUnit       = $cutOfUnit;
        $this->isPreview       = $isPreview;
        $this->inquiryFormInfo = $inquiryFormInfo;
        $this->soldOutFormInfo = $soldOutFormInfo;
        $this->groupSizeTitles = $groupSizeTitles;
        $this->tripPackages    = $tripPackages ? $tripPackages->toArray() : [];
        $this->isTripMultiPackage = count($this->tripPackages) > 0;
        $this->multiPackagePricing = $multiPackagePricing;
        $redisService = new RedisService();
        $translations = $redisService->get('translations');
        if (empty($translations)) {
            $agencyTranslations = [];
            if ($agency = agency()) {
                $translations = Translation::with(['agencyTranslations' => function ($query) use ($agency) {
                    $query->where(['agency_id' => $agency->id, 'language_id' => $agency->language_id]);
                }])->get();
                $agencyTranslations = $translations->mapWithKeys(function ($translation) {
                    // Check if agencyTranslations exists and has a translated_value
                    $translatedValue = optional($translation->agencyTranslations->first())->translated_value;
                    // Use translated_value if present, otherwise fallback to the keyword
                    return [$translation->keywords => $translatedValue ?? $translation->keywords];
                })->toArray();
            }
            //check if agencyTranslation is empty array or not
            if (empty($agencyTranslations)) {
                $agencyTranslations = Translation::pluck('english', 'keywords')->toArray();
            }
            $redisService->set('translations', $agencyTranslations);
            $translations = $redisService->get('translations');
        }
        if ($customBookingLink) {
            $this->show_custom_booking_link = true;
            $this->custom_booking_link = $customBookingLink;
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
                $date_block['translated_start_date'] = $date_explode[0] . ' ' . $translations[$date_explode[1]] . ' ' . $date_explode[2];
                $date_block['translated_end_day'] = $translations[$date_block['end']['day']];
                $date_explode = explode(' ', $date_block['end']['date']);
                $date_block['translated_end_date'] = $date_explode[0] . ' ' . $translations[$date_explode[1]] . ' ' . $date_explode[2];

                //                update price and discount_percentage
                //                $date_block['price']['discount_percentage'] = $date_block['price']['discount'] ? roundOff((($date_block['price']['discount'] / $date_block['price']['crossed'])) * 100) : 0;
                //                manipulate group_size_details
                if (!empty($date_block['price']['group_size_details'])) {
                    foreach ($date_block['price']['group_size_details'] as &$group_size_detail) {
                        $group_size_detail['discount_percentage'] = $date_block['price']['crossed'] ? roundOff((($date_block['price']['crossed'] - $group_size_detail['price']) / $date_block['price']['crossed']) * 100) : 0;
                    }
                    unset($group_size_detail);
                }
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
        if ($this->prevIndex) {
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
