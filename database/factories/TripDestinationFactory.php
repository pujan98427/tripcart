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
            'description' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit aptent facilisi, suspendisse iaculis varius eu himenaeos dictumst nisi magna, ultricies felis cras dapibus ligula maecenas mi congue. Dictum curae dignissim vestibulum maecenas quisque hac et, mauris senectus lacus ad dapibus tincidunt consequat, litora nulla class at massa integer. Id ligula congue torquent consequat lectus mollis ac nunc, netus sociosqu phasellus turpis pulvinar dictum.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
