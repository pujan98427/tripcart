<?php

namespace App\Livewire;

use Livewire\Component;

class TripFaqs extends Component
{
    public $faqs = [];
    public $expandItinerary = false;
    public string $sectionTitle = "Frequently Asked Questions";


    public function mount($faqs, ?string $faqSectionTitle = null): void
    {
        $this->faqs = $faqs;

        if ($faqSectionTitle) {
            $this->sectionTitle = $faqSectionTitle;
        }
    }

    public function render()
    {
        return view('livewire.trip-faqs');
    }
}
