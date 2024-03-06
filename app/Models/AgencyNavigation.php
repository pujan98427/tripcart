<?php

namespace App\Models;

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
                'name' => 'Trips',
                'link' => null,
                'links' => [
                    [
                        'name' => 'Everest Trip',
                        'link' => '/trips/everest-trip',
                        'links' => [
                            [
                                'name' => 'Everest Trip - 3 days',
                                'link' => '/trips/everest-trip-short'
                            ],
                            [
                                'name' => 'Everest Trip - 15 days',
                                'link' => '/trips/everest-trip-long'
                            ]
                        ]
                    ],
                    [
                        'name' => 'ABC Trek',
                        'link' => '/trips/abc-treck'
                    ]
                ]
            ],
            [
                'name' => 'Privacy and Policy',
                'link' => '/pages/privacy-policy'
            ],
        ];
    }
}
