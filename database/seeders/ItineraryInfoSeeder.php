<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Tour\ItineraryInfo;
use Illuminate\Database\Seeder;

class ItineraryInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itineryInfos = [
            ['name' => 'Trek Distance', 'slug' => 'trek-distance', 'status' => false, 'is_deletable' => false],
            ['name' => 'Highest Altitude', 'slug' => 'highest-altitude', 'status' => false, 'is_deletable' => false],
            ['name' => 'Trek Duration', 'slug' => 'trek-duration', 'status' => false, 'is_deletable' => false],
            ['name' => 'Transporation', 'slug' => 'transporation', 'status' => false, 'is_deletable' => false],
        ];
        $agencies = Agency::pluck('id')->toArray();
        foreach ($agencies as $agencyID) {
            foreach ($itineryInfos as $config) {
                ItineraryInfo::updateOrCreate(['slug' => $config['slug'], 'agency_id' => $agencyID], $config);
            }
        }
    }
}
