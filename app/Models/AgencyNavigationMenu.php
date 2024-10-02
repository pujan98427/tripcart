<?php

namespace App\Models;

use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyNavigationMenu extends Model
{
    use HasFactory;

    protected $table = 'agency_navigation_menus';

    protected $fillable = [
        'agency_navigation_id',
        'parent_id',
        'name',
        'general_id',
        'initial_slug',
        'has_children',
        'is_collection',
        'resource_type',
        'resource_id',
        'custom_link',
    ];

    public function navigation(): BelongsTo
    {
        return $this->belongsTo(AgencyNavigation::class);
    }

    public function submenus(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByAgencyNavigationMenu($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByAgencyNavigationMenu($model);
        });
    }
}
