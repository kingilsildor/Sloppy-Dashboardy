<?php

namespace Database\Factories;

use App\Models\Plant;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Plant>
 */
class PlantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'interval_days' => 7,
            'due_on' => Task::today(),
        ];
    }
}
