<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\Models\RatingReview;


class CustomerReviews extends ComponentBuilder
{
    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;
        $decoded_settings = json_decode($settings);
        $layout_settings = $decoded_settings[0]->layout_settings ?? null;
        $style_settings = $decoded_settings[1]->style_settings ?? null;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));

        $agency = $userPageBlock->agency;

        $platforms = ['tripadvisor', 'google', 'trustpilot'];
        $reviews = [];

        foreach ($platforms as $platform) {
            $reviews[$platform] = RatingReview::where('agency_id', $agency->id)
                ->where('disable_review', false)
                ->with('images')
                ->where('type', $platform)
                ->latest()
                ->limit($layout_settings[3]->value)
                ->get()
                ->map(function ($review) use ($platform) {
                    $component = match ($platform) {
                        'google' => 'custom-review.google-rating',
                        'tripadvisor' => 'custom-review.tripadvisor-rating',
                        'trustpilot' => 'custom-review.trustpilot-rating',
                    };
        
                    $review->rating_html = Blade::render("<x-{$component} :rating=\"{$review->rating}\" />");
                    return $review;
                });
        }
        

        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        return Blade::render(
            'builder.' . $pageToRender,
            compact('settings', 'layout_settings','style_settings','componentIndex','reviews')
        );
    }
}
