<?php

namespace App\Services\Destination;

use App\Http\Resources\DefaultSeoMapper;
use App\Http\Resources\SeoMapper;
use App\Models\TripDestination;

class DestinationService
{
    public function destinationDetail(TripDestination $destination)  :TripDestination
    {
        return $destination->load([
            'seoSetting',
            'seoSocialSetting.galleries',
            'galleries',
            'trips',
            'parentDestination',
            'childDestinations',
            'defaultImage.image',
        ]);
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
