<?php

namespace Database\Factories;

use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TripFactory extends Factory
{
    protected $model = Trip::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->name();
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'duration_type' => $this->faker->randomElement(['Hour', 'Day']),
            'duration_value_day' => $this->faker->numberBetween(1,5),
            'starting_date_time' => Carbon::now(),
            'age_range' => $this->faker->word(),
            'has_cut_off' => $this->faker->boolean(),
            'cut_off_date_time' => Carbon::now(),
            'description' => $this->faker->text(),
            'is_active' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'user_id' => $this->faker->numberBetween(1,2),
        ];
    }
}
