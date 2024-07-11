<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripIncludeExclude;
use App\Models\TripItinerary;
use App\Models\TripMap;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (App::Environment() === 'local') {
            $this->call([UserSeeder::class]);
            TripActivity::factory()->count(10)->create();
            TripDestination::factory()->count(10)->create();
            Trip::factory()->count(20)->create();
            //            TripFaq::factory()->count(20)->create();
            TripIncludeExclude::factory()->count(10)->create();
            TripItinerary::factory()->count(10)->create();
            TripMap::factory()->count(10)->create();
            $this->call([TripActivityTripPivotSeeder::class, TripDestinationTripPivotSeeder::class]);
        }
        $this->call([
            GlobalTripMetaSeeder::class,
            TripInfoSeeder::class,
            TravelCategorySeeder::class,
            TripMealSeeder::class,
            PaymentGatewaySeeder::class,
            PaymentGatewayCredentialFieldSeeder::class,
            SeoSeeder::class,
            CountriesTableSeeder::class,
            TimezonesTableSeeder::class,
            PaymentPlanSeeder::class,
            PageTypeSeeder::class,
        ]);
    }
}
