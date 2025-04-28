<?php
namespace App\Http\Resources\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourFaqResource extends JsonResource
{
    /**
     * Transform the TripFaq into an array using the related faqable model.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $faq = $this->faqable;

        if (!$faq) {
            return [];
        }

        return [
            'id'          => $faq->id,
            'title'       => $faq->title,
            'description' => json_decode($faq->description),
            'type'        => $faq->type,
        ];
    }
}
