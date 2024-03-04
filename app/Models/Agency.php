<?php

namespace App\Models;

use App\Services\AgencyNavigationLinksService;
use App\Traits\AgencyHomePage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Agency extends Model
{
    use HasFactory, AgencyHomePage;

    protected $table = 'agencies';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'travel_category_id',
        'has_custom_domain',
        'domain', // ! the domain is not unique in database level
        'currency',
        'custom_domain'
    ];

    public function category(): HasOne
    {
        return $this->hasOne(TravelCategory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function menus(): HasMany
    {
        return $this->hasMany(AgencyNavigation::class);
    }

    public function defaultOfManyMenu(): HasOne
    {
        return $this->hasOne(AgencyNavigation::class)
            ->oldestOfMany();
    }

    public function navigationMenuProvider(): array|Collection
    {
        if ($this->defaultOfManyMenu) {
            return $this->defaultOfManyMenu->menu_items;
        }

        $seo = Seo::where('user_id', $this->user_id)->first();

        $linkService = new AgencyNavigationLinksService($this->domain);

        return Cache::remember($this->domain . '__default_navigation', config('travel-sass.cache_timing'), function () use ($linkService, $seo) {
            return [
                [
                    'name' => 'Home',
                    'link' => '/',
                    'links' => []
                ], [
                    'name' => 'Trips',
                    'link' => $linkService->urlPath($this->useAgencyHomePage('', $this) . '/' . $seo->trip),
                    'links' => []
                ], [
                    'name' => 'Destinations',
                    'link' => $linkService->urlPath($this->useAgencyHomePage('', $this) . '/' . $seo->destination),
                    'links' => []
                ], [
                    'name' => 'Activities',
                    'link' => $linkService->urlPath($this->useAgencyHomePage('', $this) . '/' . $seo->activity),
                    'links' => []
                ]
            ];
        });
    }
}
