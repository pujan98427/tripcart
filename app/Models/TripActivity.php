<?php

namespace App\Models;

use App\QueryFilters\SearchActivity;
use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class TripActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'user_id',
        'agency_id',
        'description',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public static function filteredActivityList()
    {
        $activities = TripActivity::query()
            ->select(['id', 'name', 'slug', 'is_active', 'description'])
            ->with('galleries')
            ->withCount('trips')
            ->where('agency_id', userAgency('id'))
            ->latest();

        return app(Pipeline::class)
            ->send($activities)
            ->through([
                SearchActivity::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class, 'trip_activity_trip', 'trip_activity_id', 'trip_id');
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public function seoSetting(): MorphOne
    {
        return $this->morphOne(PageSeoSetting::class, 'seoable');
    }

    public function seoSocialSetting(): MorphMany
    {
        return $this->morphMany(PageSocialSeoSetting::class, 'seoable');
    }

    public function defaultImage(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable')->oldest();
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByActivity($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByActivity($model);
        });
    }
}
