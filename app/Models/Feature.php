<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feature extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'user_id',
        'agency_id',
        'is_redirection_enabled',
        'is_custom_script_enabled',
        'is_custom_css_enabled',
        'is_reCaptcha_enabled',
        'is_group_size_enabled',
        'is_cookie_consent_enabled',
        'is_altitude_chart_enabled',
        'is_itinerary_info_enabled',
        'is_notice_bar_enabled',
        'is_google_translate_enabled',
        'custom_scripts_header',
        'custom_scripts_body',
        'custom_scripts_footer',
        'custom_css',
        'reCaptcha_version',
        'reCaptcha_site_key',
        'reCaptcha_callback',
        'reCaptcha_secret_key',
        'is_white_label_enabled',
        'is_social_sharing_enabled',
        'is_reusable_blocks_enabled',
        'is_jquery_enabled',
        'custom_checkout',
        'google_scripts',
        'is_travel_insurance_enabled',
    ];
    protected $casts = [
        'is_redirection_enabled' => 'boolean',
        'is_custom_script_enabled' => 'boolean',
        'is_custom_css_enabled' => 'boolean',
        'is_reCaptcha_enabled' => 'boolean',

    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function redirections(): HasMany
    {
        return $this->hasMany(FeatureRedirection::class);
    }

    // Define the scope to handle cases
    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
}
