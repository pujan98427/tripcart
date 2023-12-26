<?php

namespace App\Traits;

trait MediaLibraryHelper
{
    public function getMediaCollectionName(): string
    {
        return 'collection-'. auth()->id();
    }
}
