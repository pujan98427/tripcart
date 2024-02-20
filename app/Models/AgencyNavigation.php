<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyNavigation extends Model
{
    use HasFactory;

    protected $table = 'agency_navigations';

    protected $fillable = [
        'agency_id',
        'slug',
        'title',
        'preview_items',
        'menu_items'
    ];

    protected $casts = [
        'menu_items' => 'json'
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function defaultMenuItems(): array
    {
        return [
            [
                'id' => 'gASdasjhdsKt',
                'name' => 'Home',
                'href' => '/'
            ],
            [
                'id' => 'ASabaasmBG',
                'name' => 'Trips',
                'href' => null,
                'submenu' => [
                    [
                        'id' => 'SDFSDcssdfs',
                        'name' => 'Everest Trip',
                        'href' => '/trips/everest-trip'
                    ],
                    [
                        'id' => 'FVFewrweccdf',
                        'name' => 'ABC Trek',
                        'href' => '/trips/abc-treck'
                    ]
                ]
            ],
            [
                'id' => 'kdjsbf kewEW',
                'name' => 'Privacy and Policy',
                'href' => '/pages/privacy-policy'
            ],
        ];
    }
}
