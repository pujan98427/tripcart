<?php

namespace App\Services\Tour;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\Trip;

class TourService
{
    public function tripDetail(Trip $tour)
    {
        return $tour->load([
            'seoSetting',
            'seoSocialSetting.galleries',
            'faqs.faqable',
            'faqs.faq',
            'galleries',
            'map.galleries',
            'itineraries',
            'itineraries.galleries',
            'include_excludes',
            'prices' => function ($query) {
                $query->with('groupDiscounts');
            },
            'cutOfDetail',
            'destinations',
            'activities',
            'difficultyLevel',
            'defaultImage.image',
            'defaultPrice'
        ]);
    }

    public function pagable(Trip $tour)
    {
        return [
            'id'   => $tour->id,
            'type' => Trip::class
        ];
    }

    public function seoMetaHeader($tour)
    {
        $seoMetaHeader  = $tour->seoSetting ?: new \stdClass();
        if ($tour->seoSocialSetting && count($tour->seoSocialSetting) > 0) {
            $seoMetaHeader->socialSettings = $tour->seoSocialSetting;
            $mapper                        = new SeoMapper();
            $seoMetaHeaders                = $mapper->toArray($seoMetaHeader);
        } else {
            $mapper         = new DefaultSeoMapper();
            $seoMetaHeaders = $mapper->toArray($tour);
        }
        return $seoMetaHeaders;
    }

    public function faqSchemas($tour)
    {
        $faq_schemas = [];
        if ($tour->faqs->count()) {
            foreach ($tour->faqs as $faq) {
                if ($faq->faqable?->description) {
                    $answer        = data_get((json_decode($faq->faqable->description, true) ?? [])["blocks"],
                        "0.data.text"
                    );
                    $faq_schemas[] = [
                        '@type'          => "Question",
                        'name'           => $faq->faqable->title,
                        'acceptedAnswer' => [
                            '@type' => "Answer",
                            'text'  => $answer
                        ],
                    ];
                }
            }
        }
        return $faq_schemas;
    }

    public function relatedTours($tour)
    {
        return Trip::query()
            ->with(['destinations', 'defaultImage.image', 'defaultPrice', 'difficultyLevel'])
            ->where([
                'initial_factory' => false,
                'is_active'       => true,
                'agency_id'       => $tour->agency_id,
            ])
            ->whereHas('destinations', function ($query) use ($tour) {
                $query->whereIn('trip_destinations.id', $tour['destinations']->pluck('id'));
            })
            ->whereNotIn('id', [$tour->id])
            ->limit(6)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
