<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\TourTabs;
use Illuminate\Database\Seeder;

class TourTabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tabs = [
            [
                'name' => 'Overview',
                'slug' => 'overview',
                'status' => true,
                'order' => 1,
            ],
            [
                'name' => 'Itinerary',
                'slug' => 'itinerary',
                'status' => true,
                'order' => 2,
            ],
            [
                'name' => 'Cost',
                'slug' => 'cost',
                'status' => true,
                'order' => 3,
            ],
            [
                'name' => 'Booking',
                'slug' => 'booking',
                'status' => true,
                'order' => 4,
            ],
            [
                'name' => 'Map',
                'slug' => 'map',
                'status' => true,
                'order' => 5,
            ],
            [
                'name' => 'Reviews',
                'slug' => 'reviews',
                'status' => true,
                'order' => 6,
            ],
            [
                'name' => 'FAQs',
                'slug' => 'faqs',
                'status' => true,
                'order' => 7,
            ],
            [
                'name' => 'Other',
                'slug' => 'other',
                'status' => true,
                'order' => 8,
            ]
        ];

        $agencies = Agency::pluck('id')->toArray();
        foreach ($agencies as $agencyID) {
            foreach ($tabs as $tab) {
                TourTabs::updateOrCreate(
                    [
                        'agency_id' => $agencyID,
                        'slug' => $tab['slug'],
                    ],
                    [
                        'name' => $tab['name'],
                        'status' => $tab['status'],
                        'order' => $tab['order']
                    ]
                );
            }
        }
    }
}
