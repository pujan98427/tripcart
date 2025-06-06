<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateTripItineraryListFormatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('trip_itineraries')->orderBy('id')->chunk(100, function ($itineraries) {
            foreach ($itineraries as $itinerary) {
                $description = json_decode($itinerary->description, true);

                if (!$description || !isset($description['blocks'])) {
                    continue;
                }

                $modified = false;

                foreach ($description['blocks'] as &$block) {
                    if ($block['type'] === 'list' && isset($block['data']['items']) && is_array($block['data']['items'])) {
                        // Check if already in new format (i.e., array of associative arrays)
                        if (isset($block['data']['items'][0]) && is_string($block['data']['items'][0])) {
                            $block['data']['items'] = array_map(function ($item) {
                                return [
                                    'content' => $item,
                                    'items' => [],
                                ];
                            }, $block['data']['items']);

                            $modified = true;
                        }
                    }
                }

                if ($modified) {
                    DB::table('trip_itineraries')
                        ->where('id', $itinerary->id)
                        ->update(['description' => json_encode($description)]);
                }
            }
        });

        $this->command->info('Trip Itinerary list formats updated successfully.');
    }
}
