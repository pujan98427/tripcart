<?php

namespace Database\Seeders;

use App\Models\CustomTripInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TourInfoShowTourSearchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultInfos = [
            "duration" => true,
            "age-range" => true,
            "destination" => true,
            "group-size" => false,
            "activities" => true,
            "difficulty" => true,
        ];
        foreach ($defaultInfos as $info => $showInTourSearch) {
            CustomTripInfo::where('slug', $info)->update([
                'show_in_trip_list' => $showInTourSearch,
            ]);
        }
    }
}
