<?php

namespace App\Models;

use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgencyNavigation extends Model
{
    use HasFactory;

    protected $table = 'agency_navigations';

    protected $fillable = [
        'agency_id',
        'slug',
        'title',
        'preview_items'
    ];

    protected $casts = [
        'menu_items' => 'json'
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function menus(): HasMany
    {
        return $this->hasMany(AgencyNavigationMenu::class);
    }

    public function defaultMenuItems(): array
    {
        return [
            [
                'name' => 'Home',
                'link' => '/'
            ],
            [
                'name' => 'Tours',
                'link' => null,
                'links' => [
                    [
                        'name' => 'Everest Trip',
                        'link' => '/tours/everest-trip',
                        'links' => [
                            [
                                'name' => 'Everest Trip - 3 days',
                                'link' => '/tours/everest-trip-short'
                            ],
                            [
                                'name' => 'Everest Trip - 15 days',
                                'link' => '/tours/everest-trip-long'
                            ]
                        ]
                    ],
                    [
                        'name' => 'ABC Trek',
                        'link' => '/tours/abc-treck'
                    ]
                ]
            ],
            [
                'name' => 'Privacy and Policy',
                'link' => '/pages/privacy-policy'
            ],
        ];
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByAgencyNavigation($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByAgencyNavigation($model);
        });
    }
}
