<?php

namespace App\Livewire;

use App\Http\Resources\RatingReviewResource;
use App\Models\RatingReview;
use Livewire\Component;

class CustomReview extends Component
{
    public $selectedReviews =[];
    public $selectedReview ='';
    public $type = 'google';
    public $perPage = 10;
    public function mount($selectedReviews=[])
    {
        $this->selectedReviews = $selectedReviews;
        $this->selectedReview = $this->selectedReviews? $this->selectedReviews[0] : '';
    }

    public function setSelectedReview($review): void
    {
        $this->selectedReview = $review;
    }

    public function render()
    {
        $reviews = $this->getReviews();
        return view('livewire.custom-review', compact(['reviews']));
    }

    public function getReviews()
    {
        $page = request()->has('page') ? request('page') : 1;
        $reviews = RatingReview::query()
            ->with(['images', 'trips'])
            ->where(['agency_id' => agency('id'), 'type' => $this->type])
            ->latest()
            ->paginate($this->perPage, ['*'], 'page', $page);

        $nextPage = $reviews->currentPage() + 1;
        $hasMorePages = $reviews->hasMorePages();
        $averageRating = ceil(RatingReview::average('rating') * 10) / 10;
        $totalReviews = RatingReview::where(['agency_id' => agency('id'), 'type' => $this->type])->count();
        
        return [
            'data' => RatingReviewResource::collection($reviews)??[],
            'next_page' => $hasMorePages ? $nextPage : null,
            'has_more_pages' => $hasMorePages,
            'average_rating' => $averageRating,
            'total_reviews' => $totalReviews
        ];
    }
    
}
