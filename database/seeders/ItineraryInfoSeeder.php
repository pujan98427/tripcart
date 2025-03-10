<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Tour\ItineraryInfo;
use App\Models\Widget\AltitudeChartConfig;
use Illuminate\Database\Seeder;

class ItineraryInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $itineryInfos = [
            ['name' => 'Trek Distance', "icon" => "person-hiking", 'slug' => 'trek-distance', 'status' => false, 'is_deletable' => false],
            ['name' => 'Highest Altitude', "icon" => "mountain-sun", 'slug' => 'highest-altitude', 'status' => false, 'is_deletable' => false],
            ['name' => 'Trek Duration', "icon" => "hourglass", 'slug' => 'trek-duration', 'status' => false, 'is_deletable' => false],
            ['name' => 'Transporation', "icon" => "bus-simple", 'slug' => 'transporation', 'status' => false, 'is_deletable' => false],
        ];
        $agencies = Agency::pluck('id')->toArray();
        foreach ($agencies as $agencyID) {
            foreach ($itineryInfos as $config) {
                ItineraryInfo::updateOrCreate(['slug' => $config['slug'], 'agency_id' => $agencyID], $config);
            }
            AltitudeChartConfig::updateOrCreate(['agency_id' => $agencyID], ['is_enabled' => false, 'title' => 'Altitude Chart', 'description' => 'Configure the settings for the Altitude chart for your tours.', 'position' => 'above-itinerary', 'theme_color' => 'rgba(1, 139, 255, 1)', 'altitude_unit' => 'meter']);
        }
    }
}
