<?php

namespace App\Models;

use App\Enums\DepositType;
use App\Services\AgencyNavigationLinksService;
use App\Services\Navigations\ShowService as NavigationShowService;
use App\Services\Cache\AgencyCacheService;
use App\Traits\AgencyHomePage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class Agency extends Model
{
    use HasFactory, AgencyHomePage, SoftDeletes;

    protected $table = 'agencies';

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'travel_category_id',
        'has_custom_domain',
        'domain', // ! the domain is not unique in database level
        'currency',
        'custom_domain',
        'trial_ends_at',
        'deposit_type',
        'deposit_value',
        'accept_deposit_payment',
        'setup_widget_complete',
        'website_configured',
        'language_id',
    ];

    public function seo(): HasOne
    {
        return $this->hasOne(Seo::class);
    }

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

    public function Subscriptions(): HasMany
    {
        return $this->hasMany(AgencySubscription::class);
    }

    public function defaultOfManyMenu(): HasOne
    {
        return $this->hasOne(AgencyNavigation::class)
            ->latestOfMany();
    }

    public function globalSetting(): HasOne
    {
        return $this->hasOne(GlobalSetting::class);
    }

    public function navigationMenuProvider(): array | Collection
    {
        $linkService = new AgencyNavigationLinksService();

        // if ($this->defaultOfManyMenu) {
        /**
         * * Cache will be cleared
         * ? 1. SEO settings updated => [SeoController::class, 'update']:43
         * ? 2. Domain settings changed => [AgencyController::class, 'updateDomain']:129
         */
        //     return Cache::remember($this->domain . '__default_of_many_menu', config('travel-sass.cache_timing'), function () use ($linkService) {
        //         $slugService = new NavigationShowService($this->defaultOfManyMenu->menus);

        //         return $slugService->flatten()
        //             ->group()
        //             ->slugify($this->user_id)
        //             ->menuForFrontend($linkService, $this->useAgencyHomePage($this));
        //     });
        // }
        $agencyID = auth()->check() ? userAgency('id') : agency('id');
        $agency_seo_cache_name = "agency_seo_{$agencyID}";
        if (Cache::has($agency_seo_cache_name)) {
            $seo = Cache::get($agency_seo_cache_name);
        }else{
            $seo = Seo::where('agency_id', $agencyID)->first();
            Cache::put($agency_seo_cache_name, $seo, now()->addDay());
        }

        /**
         * * Cache will be cleared
         * ? 1. SEO settings updated => [SeoController::class, 'update']:42
         * ? 2. Domain settings changed => [AgencyController::class, 'updateDomain']:128
         */
        return Cache::remember($this->domain . '__default_navigation', config('travel-sass.cache_timing'), function () use ($linkService, $seo) {
            return [
                [
                    'name' => 'Home',
                    'link' => '/',
                    'links' => []
                ],
                [
                    'name' => 'Tours',
                    'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/' . $seo->trip),
                    'links' => []
                ],
                [
                    'name' => 'Destinations',
                    'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/' . $seo->destination),
                    'links' => []
                ],
                [
                    'name' => 'Activities',
                    'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/' . $seo->activity),
                    'links' => []
                ],
                [
                    'name' => 'Blog',
                    'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/' . $seo->post),
                    'links' => []
                ],
                [
                    'name' => 'Contact',
                    'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/contact'),
                    'links' => []
                ]
            ];
        });
    }

    // Define the scope to handle both cases
    public function scopeFilterByDomain($query)
    {
        if (!isDevEnv()) {
            $domain = domainName();
            return $query->when(isDomain(), function ($query) use ($domain) {
                return $query->whenDomainPresent($domain);
            }, function ($query) use ($domain) {
                return $query->whenDomainNotPresent($domain);
            });
        }
    }

    // Define the query scope for when domain is present
    public function scopeWhenDomainPresent($query, $domain)
    {
        return $query->where('domain', $domain);
    }

    // Define the query scope for when domain is not present
    public function scopeWhenDomainNotPresent($query, $domain)
    {
        return $query->whereRaw("REPLACE(custom_domain, 'http://', '') = ?", [$domain])
            ->orWhereRaw("REPLACE(custom_domain, 'https://', '') = ?", [$domain]);
    }

    public function feature(): HasOne
    {
        return $this->hasOne(Feature::class);
    }

    public function featureRedirection(): HasOne
    {
        return $this->hasOne(FeatureRedirection::class);
    }

    public function defaultGatewayMethodConset(): HasOne
    {
        return $this->hasOne(GatewayMethodConset::class, 'agency_id', 'id')->where('is_default', true);
    }

    public function emailIntegration(): HasMany
    {
        return $this->hasMany(EmailIntegration::class, 'user_id');
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(TripDestination::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(TripActivity::class);
    }

    public function authProviders(): HasMany
    {
        return $this->hasMany(OAuthProvider::class);
    }

    public function faqGroups(): HasMany
    {
        return $this->hasMany(FaqGroup::class);
    }

    public function custom_trip_metas(): HasMany
    {
        return $this->hasMany(CustomTripMeta::class);
    }

    public function custom_trip_infos(): HasMany
    {
        return $this->hasMany(CustomTripInfo::class);
    }

    public function difficulty_levels(): HasMany
    {
        return $this->hasMany(DifficultyLevel::class);
    }

    public function extra_services(): HasMany
    {
        return $this->hasMany(ExtraService::class);
    }

    public function extra_service_items(): HasMany
    {
        return $this->hasMany(ExtraServiceItem::class);
    }

    public function priceCategories(): HasMany
    {
        return $this->hasMany(TripPriceCategory::class);
    }

    public function emailSequenceEmails(): HasMany
    {
        return $this->hasMany(EmailSequenceEmail::class);
    }

    public function emailSequenceGlobals(): HasOne
    {
        return $this->hasOne(EmailSequenceGlobal::class);
    }

    public function countryDetails(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function smtp()
    {
        return $this->hasOne(Smtp::class, 'agency_id');
    }

    public function getSubDomainAttribute()
    {
        return $this->domain . '.' . env('HOSTING_DOMAIN_URL');
    }

    public function bookingfee()
    {
        return $this->hasOne(BookingFee::class, 'agency_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'agency_id');
    }

    public function soldOutForm(): HasOne
    {
        return $this->hasOne(TripSoldOutForm::class);
    }

    public function mailStatus(): HasMany
    {
        return $this->hasMany(EmailNotifierStatus::class);
    }

    public function agencyValues()
    {
        return $this->hasMany(AgencyValue::class);
    }

    public function getValue($key)
    {
        return $this->agencyValues->where("key", $key)->first()->value ?? null;
    }


    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByAgency($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByAgency($model);
        });
    }
  
    public function emaillogs()
    {
        return $this->hasMany(EmailLog::class);
    }
  
    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(AgencyTranslation::class);
    }
}
