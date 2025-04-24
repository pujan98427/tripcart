<?php

namespace App\Models;

use App\QueryFilters\SearchDestination;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Routing\Pipeline;

class TripDestination extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'agency_id',
        'name',
        'slug',
        'is_active',
        'description',
        'user_id',
        'parent_id',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function getFilteredDestinationList()
    {
        $search_destination = request()->has('search_destination') ? request()->input('search_destination') : '';
        $destinations = TripDestination::query()
            ->select(['id', 'name', 'slug', 'description', 'is_active', 'created_at', 'parent_id'])
            ->with(['galleries', 'childDestinations' => function ($query) use ($search_destination) {
                $query->where(function ($query) use ($search_destination) {
                    $query->orWhere('name', 'like', "%$search_destination%");
                });
            }, 'childDestinations.galleries', 'parentDestination'])
            ->withCount(['trips as trips_count' => function ($query) {
                $query->where('is_published', 1)
                    ->where('agency_id', userAgency('id'))
                    ->whereInitialFactory(false);
            }])
            ->where('agency_id', userAgency('id'))
            ->where('parent_id', null)
            ->orderBy('created_at', 'desc');

        return app(Pipeline::class)
            ->send($destinations)
            ->through([
                SearchDestination::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }

    //    get dynamic url for destination when destination has parent destination
    //    public function getDynamicUrlAttribute()
    // if destination has parent destination then return route child_destination.index else return route destination.index
    public function getUrlAttribute()
    {
        if ($this->parent_id) {
            return route('child_destination.index', [
                'destinationSlug' => $this->parentDestination->slug,
                'destinationChildSlug' => $this->slug,
            ]);
        }
        return route('destination.index', ['destinationSlug' => $this->slug]);
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class, 'trip_destination_trip', 'trip_destination_id', 'trip_id');
    }

    public function parentDestination(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'parent_id');
    }

    public function childDestinations(): HasMany
    {
        return $this->hasMany(__CLASS__, 'parent_id');
    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable');
    }

    public function parentTripsCount(): Attribute
    {
        return new Attribute(
            get: fn() => TripDestinationTrip::query()
                ->where('trip_destination_id', $this->id)
                ->whereNotIn(
                    'trip_id',
                    TripDestinationTrip::query()
                        ->select(['trip_id'])
                        ->whereIn('trip_destination_id', $this->childDestinations->pluck('id')->toArray())
                        ->groupBy('trip_id')
                        ->pluck('trip_id')
                        ->toArray()
                )
                ->count()

        );
    }

//    public function tripsCount(): Attribute
//    {
//        return new Attribute(
//            get: fn() => TripDestinationTrip::query()
//                ->where('trip_destination_id', $this->id)
//                ->orWhereIn('trip_destination_id', $this->childDestinations->pluck('id')->toArray())
//                ->distinct('trip_id')
//                ->count('trip_id')
//        );
//    }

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
    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
}
