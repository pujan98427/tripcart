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
                'target_id' => 'overview',
                'status' => true,
                'order' => 1,
                'is_default' => true,
            ],
            [
                'name' => 'Itinerary', 
                'slug' => 'itinerary',
                'target_id' => 'itinerary',
                'status' => true,
                'order' => 2,
                'is_default' => true,
            ],
            [
                'name' => 'Cost',
                'slug' => 'cost',
                'target_id' => 'includeExclude', 
                'status' => true,
                'order' => 3,
                'is_default' => true,
            ],
            [
                'name' => 'Packages',
                'slug' => 'packages',
                'target_id' => 'packages',
                'status' => true,
                'order' => 4,
                'is_default' => true,
            ],
            [
                'name' => 'Booking',
                'slug' => 'booking',
                'target_id' => 'availability',
                'status' => true,
                'order' => 5,
                'is_default' => true,
            ],
            [
                'name' => 'Map',
                'slug' => 'map',
                'target_id' => 'map',
                'status' => true,
                'order' => 6,
                'is_default' => true,
            ],
            [
                'name' => 'Reviews',
                'slug' => 'reviews',
                'target_id' => 'reviews',
                'status' => true,
                'order' => 7,
                'is_default' => true,
            ],
            [
                'name' => 'FAQs',
                'slug' => 'faqs',
                'target_id' => 'faq',
                'status' => true,
                'order' => 8,
                'is_default' => true,
            ],
            [
                'name' => 'Others',
                'slug' => 'other',
                'target_id' => 'other_infos',
                'status' => true,
                'order' => 9,
                'is_default' => true,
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
                        'target_id' => $tab['target_id'],
                        'status' => $tab['status'],
                        'order' => $tab['order'],
                        'is_default' => $tab['is_default'],
                    ]
                );
            }
        }
    }
}
