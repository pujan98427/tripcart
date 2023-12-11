<?php

namespace Database\Factories;

use App\Models\TripExtraServices;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TripExtraServicesFactory extends Factory
{
    protected $model = TripExtraServices::class;

    public function definition(): array
    {
        return [
            'services' => $this->faker->word(),
            'trip_id' => $this->faker->numberBetween(1,20),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
