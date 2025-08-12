<?php

namespace App\Models;

use App\Models\Builder\CheckoutFormTraveler;
use App\Models\CustomPayment\CustomPayment;
use App\Models\Webhook\Webhook;
use App\Services\AgencyNavigationLinksService;
use App\Traits\AgencyHomePage;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Agency extends Model
{
    use HasFactory, AgencyHomePage, SoftDeletes, Cacheable;

    protected $table = 'agencies';
    protected $appends = ['currency_symbol'];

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
        'cloudflare_nameserver_1',
        'cloudflare_nameserver_2',
        'due_payment_reminder',
        'checkout_message',
        'deposit_for_late_bookings',
        'discount_on_full_payment',
        'discount_on_full_payment_value',
        'discount_on_full_payment_description'
    ];

    public function getCurrencySymbolAttribute()
    {
        $agencyCurrency = $this->currencySetting->currency;
        return $agencyCurrency->symbol;
    }
    public function getCurrencyAttribute()
    {
        return formatUserCurrency();
    }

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
        $agencyID = auth()->check() ? userAgency('id') : agency('id');
        $seo = Seo::where('agency_id', $agencyID)->first();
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
            ],
            [
                'name' => 'Traveler Login',
                'link' => $linkService->urlPath($this->useAgencyHomePage($this) . '/' . $seo->client_account),
                'gid' => ':id/client/' . $seo->id,
                'links' => []
            ],
        ];
    }

    // Define the scope to handle both cases
    public function scopeFilterByDomain($query)
    {
        $domain = domainName();
        return $query->when(isDomain(), function ($query) use ($domain) {
            return $query->whenDomainPresent($domain);
        }, function ($query) use ($domain) {
            return $query->whenDomainNotPresent($domain);
        });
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

    public function phoneCode(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'phone_code_id');
    }

    public function ratingReviews(): HasMany
    {
        return $this->hasMany(RatingReview::class);
    }

    public function cookieConsent(): HasOne
    {
        return $this->hasOne(CookieConsent::class);
    }

    public function customPayments(): HasMany
    {
        return $this->hasMany(CustomPayment::class);
    }


    public function socialSharings(): HasMany
    {
        return $this->hasMany(SocialSharing::class);
    }
    public function currencySetting(): HasOne
    {
        return $this->hasOne(AgencyCurrencySetting::class);
    }

    public function defaultPriceCategory()
    {
        return $this->hasOne(TripPriceCategory::class);
    }

    public function checkoutTravelerForm(): HasMany
    {
        return $this->hasMany(CheckoutFormTraveler::class);
    }

    public function hasCheckoutTravelerForm(): bool
    {
        return $this->checkoutTravelerForm()->exists();
    }
    public function webhooks(): HasMany
    {
        return $this->hasMany(Webhook::class);
    }
    public function travelInsurance()
    {
        return $this->hasOne(TravelInsurance::class);
    }
}
