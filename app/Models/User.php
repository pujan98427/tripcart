<?php

namespace App\Models;

use App\Enums\UserType;
use App\Services\Cache\AgencyCacheService;
use App\Traits\Sluggable;
use Carbon\Carbon;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use LaravelAndVueJS\Traits\LaravelPermissionToVueJS;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, Sluggable, HasRoles, LaravelPermissionToVueJS, Billable, CanResetPassword;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'slug',
        'avatar',
        'email',
        'password',
        'phone',
        'email_verified_at',
        'user_type',
        'last_login_at',
        'last_seen_at',
        'is_active',
        'trial_ends_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'last_seen_at' => 'datetime'
    ];

    public function emailIntegration()
    {
        return $this->hasMany(EmailIntegration::class, 'user_id');
    }

    public function brevo()
    {
        return $this->hasOne(Brevo::class, 'user_id');
    }

    public function smtp()
    {
        return $this->hasOne(Smtp::class, 'user_id');
    }

    public function sendgrid()
    {
        return $this->hasOne(Sendgrid::class, 'user_id');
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

    public function agency(): \Illuminate\Database\Eloquent\Relations\BelongsTo | bool
    {
        if (!in_array($this->user_type, [UserType::TRAVELADMIN->value, UserType::TRAVELAGENT->value], true)) {
            return false;
        }
        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function agencies()
    {
        return $this->belongsToMany(Agency::class, 'user_agencies', 'user_id', 'agency_id');
    }

    public function userAgency(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        if (!in_array($this->user_type, [UserType::TRAVELADMIN->value, UserType::TRAVELAGENT->value], true)) {
            return false;
        }

        return $this->belongsTo(Agency::class, 'agency_id');
    }

    public function faqGroups(): HasMany
    {
        return $this->hasMany(FaqGroup::class);
    }
    public function custom_trip_metas(): HasMany
    {
        return $this->hasMany(CustomTripMeta::class);
    }

    public function seo(): HasOne
    {
        return $this->hasOne(Seo::class);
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

    public function avatar(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable');
    }

    public function timezone()
    {
        return $this->belongsTo(Timezone::class);
    }

    public function globalSetting()
    {
        return $this->hasOne(GlobalSetting::class);
    }
    public function getUserType()
    {
        return $this->user_type;
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    public function agencySubscriptions(): HasMany
    {
        return $this->hasMany(AgencySubscription::class, 'agency_id', 'agency_id');
    }
    protected $appends = ['is_subscribed'];

    public function getIsSubscribedAttribute()
    {
        $latestSubscription = $this->agencySubscriptions()->latest()->first();
        if ($latestSubscription) {
            return $latestSubscription->expires_at > Carbon::now();
        }
        return false;
    }
    public function feature()
    {
        return $this->hasOne(Feature::class);
    }

    public function toggles()
    {
        return $this->hasMany(UserToggle::class);
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByCommonFeature($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByCommonFeature($model);
        });
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function userAgencies()
    {
        return $this->hasMany(UserAgency::class);
    }
}
