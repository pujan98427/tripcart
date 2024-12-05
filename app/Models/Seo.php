<?php

namespace App\Models;

use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seo extends Model
{
    protected $fillable = [
        'user_id',
        'agency_id',
        'trip',
        'activity',
        'destination',
        'post_category',
        'post',
        'blog_page',
        'client_account',
        'is_breadcrumb_enabled',
        'breadcrumb_separator',
        'homepage_label',
        'is_trip_schema_enabled',
        'is_post_schema_enabled',
        'is_faq_schema_enabled',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function seoDetails(): HasMany
    {
        return $this->hasMany(SeoDetail::class);
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheBySeo($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheBySeo($model);
        });
    }
}
