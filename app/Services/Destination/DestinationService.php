<?php

namespace App\Services\Destination;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\TripDestination;

class DestinationService
{
    public function destinationDetail(TripDestination $destination)
    {
        return $destination->load([
            'seoSetting',
            'seoSocialSetting.galleries',
            'galleries',
            'trips',
            'parentDestination',
            'childDestinations',
            'parentTripsCount',
            'tripsCount',
            'defaultImage.image',
        ]);
    }

    public function pagable(TripDestination $destination)
    {
        return [
            'id'   => $destination->id,
            'type' => TripDestination::class
        ];
    }

    public function seoMetaHeader($destination)
    {
        $seoMetaHeader  = $destination->seoSetting ?: new \stdClass();
        if ($destination->seoSocialSetting && count($destination->seoSocialSetting) > 0) {
            $seoMetaHeader->socialSettings = $destination->seoSocialSetting;
            $mapper                        = new SeoMapper();
            $seoMetaHeaders                = $mapper->toArray($seoMetaHeader);
        } else {
            $mapper         = new DefaultSeoMapper();
            $seoMetaHeaders = $mapper->toArray($destination);
        }
        return $seoMetaHeaders;
    }
}
