<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Pagination\LengthAwarePaginator;

class TripReview extends Component
{
    public $review_label = null;
    public $tripadvisor_reviews = null;
    public $google_reviews = null;
    public $trustpilot_reviews = null;
    public $perPage = 3;
    public $tripadvisorData = [];
    public $currentTripadvisorIndex = 0;
    public $googleData = [];
    public $currentGoogleIndex = 0;
    public $trustpilotData = [];
    public $currentTrustpilotIndex = 0;

    public function mount($review_label, $tripadvisor_reviews, $google_reviews, $trustpilot_reviews)
    {
        $this->review_label = $review_label;
        $this->tripadvisor_reviews = $tripadvisor_reviews;
        $this->google_reviews = $google_reviews;
        $this->trustpilot_reviews = $trustpilot_reviews;
        if ($this->tripadvisor_reviews) {
            $this->loadMoreData('tripadvisor');
        }
        if ($this->google_reviews) {
            $this->loadMoreData('google');
        }
        if ($this->trustpilot_reviews) {
            $this->loadMoreData('trustpilot');
        }
    }

    public function loadMoreData($review_type){
        switch ($review_type) {
            case 'tripadvisor':
                $tripadvisorReviewData = array_slice($this->tripadvisor_reviews['reviews'], $this->currentTripadvisorIndex, $this->perPage);
                // Merge the new data into the already loaded data
                $this->tripadvisorData = array_merge($this->tripadvisorData, $tripadvisorReviewData);
                // Update the current index
                $this->currentTripadvisorIndex += $this->perPage;
                break;
            case 'google':
                $googleReviewData = array_slice($this->google_reviews['reviews'], $this->currentGoogleIndex, $this->perPage);
                // Merge the new data into the already loaded data
                $this->googleData = array_merge($this->googleData, $googleReviewData);
                // Update the current index
                $this->currentGoogleIndex += $this->perPage;
                break;
            case 'trustpilot':
                $trustpilotReviewData = array_slice($this->trustpilot_reviews['reviews'], $this->currentTrustpilotIndex, $this->perPage);
                // Merge the new data into the already loaded data
                $this->trustpilotData = array_merge($this->trustpilotData, $trustpilotReviewData);
                // Update the current index
                $this->currentTrustpilotIndex += $this->perPage;
                break;
            default:
                $tripadvisorReviewData = array_slice($this->tripadvisor_reviews['reviews'], $this->currentTripadvisorIndex, $this->perPage);
                // Merge the new data into the already loaded data
                $this->tripadvisorData = array_merge($this->tripadvisorData, $tripadvisorReviewData);
                // Update the current index
                $this->currentTripadvisorIndex += $this->perPage;
                break;
        }
    }

    public function render()
    {
        return view('livewire.trip-review');
    }
}
