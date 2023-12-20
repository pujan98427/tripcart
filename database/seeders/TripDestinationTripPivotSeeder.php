<?php

namespace Database\Seeders;

use App\Models\TripDestinationTrip;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripDestinationTripPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i<=10; $i++) {
            TripDestinationTrip::create([
                'trip_destination_id' => $i,
                'trip_id' => $i,
            ]);
        }
    }
}
