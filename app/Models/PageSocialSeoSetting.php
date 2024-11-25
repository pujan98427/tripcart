<?php

namespace App\Models;

use App\Enums\PageSeoSettingType;
use App\Enums\PageSocialSeoSettingType;
use App\Services\Cache\SeoCacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class PageSocialSeoSetting extends Model
{
    protected $fillable = [
        'seoable_id',
        'seoable_type',
        'agency_id',
        'social_media_type_id',
        'type',
        'title',
        'description',
    ];

    protected $casts = [
        'seoable_type' => PageSeoSettingType::class,
        'type'         => PageSocialSeoSettingType::class,
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable')->withTimestamps();
    }
    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
    public function scopeFilterByDestination($query)
    {
        return $query->where('seoable_type', TripDestination::class);
    }
    public function scopeFilterByActivity($query)
    {
        return $query->where('seoable_type', TripActivity::class);
    }
    public function scopeFilterByHome($query)
    {
        return $query->where('seoable_type', Home::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            SeoCacheService::clearCache($model);
        });
        static::deleted(function ($model) {
            SeoCacheService::clearCache($model);
        });
    }
}
