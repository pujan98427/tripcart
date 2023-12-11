<?php

namespace Database\Factories;

use App\Models\TripDestination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TripDestinationFactory extends Factory
{
    protected $model = TripDestination::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->country();
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'is_active' => $this->faker->boolean(),
            'user_id' => $this->faker->numberBetween(1, 2),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
