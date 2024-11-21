<?php

namespace App\Models;

use App\Enums\PageSeoSettingType;
use App\Services\Cache\SeoCacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PageSeoSetting extends Model
{
    protected $fillable = [
        'seoable_id',
        'agency_id',
        'seoable_type',
        'title',
        'description',
        'canonical_url',
        'index',
        'no_index',
        'no_follow',
        'no_image_index',
        'no_snippet',
        'no_archive',
    ];

    protected $casts = [
        'seoable_type'   => PageSeoSettingType::class,
        'index'          => 'boolean',
        'no_index'       => 'boolean',
        'no_follow'      => 'boolean',
        'no_archive'     => 'boolean',
        'no_image_index' => 'boolean',
        'no_snippet'     => 'boolean'
    ];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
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
