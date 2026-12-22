<?php

namespace Database\Factories;

use App\Enums\ReminderType;
use App\Models\Reminder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reminder>
 */
class ReminderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => ReminderType::Timer,
            'title' => fake()->words(2, true),
            'remind_at' => now(),
        ];
    }
}
