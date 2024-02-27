<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Agency extends Model
{
    use HasFactory;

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

    public function defaultOfMany(): HasOne
    {
        return $this->hasOne(AgencyNavigation::class)->oldestOfMany();
    }
}
