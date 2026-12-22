<?php

namespace Database\Factories;

use App\Enums\WidgetType;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Widget>
 */
class WidgetFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => WidgetType::Clock,
            'x' => 0,
            'y' => 0,
            'w' => 5,
            'h' => 2,
            'settings' => WidgetType::Clock->defaultSettings(),
        ];
    }

    public function household(): static
    {
        return $this->state(['user_id' => null]);
    }

    public function weather(): static
    {
        return $this->state([
            'type' => WidgetType::Weather,
            'settings' => ['location' => ['name' => 'Utrecht', 'latitude' => 52.09, 'longitude' => 5.12]],
        ]);
    }
}
