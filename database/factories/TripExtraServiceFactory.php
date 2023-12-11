<?php

namespace Database\Factories;

use App\Models\TripExtraService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TripExtraServiceFactory extends Factory
{
    protected $model = TripExtraService::class;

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
