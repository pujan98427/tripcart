<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripCustomTourTabSeeder extends Seeder
{
    public function run(): void
    {
        $updatedTourTabs = 0;
        $updatedTabIds = [];
        DB::table('custom_tour_tabs')->orderBy('id')->chunk(100, function ($customTourTabs) use( &$updatedTourTabs, &$updatedTabIds) {
            foreach ($customTourTabs as $customTourTab) {
                $description = json_decode($customTourTab->description, true);

                if (!$description || !isset($description['blocks'])) {
                    continue;
                }

                $modified = false;

                foreach ($description['blocks'] as &$block) {
                    if ($block['type'] === 'nestedList') {
                        $block['type'] = 'list';
                        $modified = true;
                    }
                }

                if ($modified) {
                    $updatedTourTabs = $updatedTourTabs + 1;
                    $updatedTabIds[] = $customTourTab->id;
                    DB::table('custom_tour_tabs')
                        ->where('id', $customTourTab->id)
                        ->update(['description' => json_encode($description)]);
                }
            }
        });

        $this->command->info('Trips custom tour tab nestedList types converted to list. Updated: ' . $updatedTourTabs . ' tabs.');
        if (!empty($updatedTripIds)) {
            $this->command->info('Updated trip IDs: ' . implode(', ', $updatedTourTabs));
        }
    }
}
