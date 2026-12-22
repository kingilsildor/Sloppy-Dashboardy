<?php

namespace Database\Factories;

use App\Models\Calendar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Calendar>
 */
class CalendarFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->word(),
            'url' => 'https://calendar.google.com/calendar/ical/'.fake()->unique()->lexify('????????').'%40example.com/private-abc123/basic.ics',
        ];
    }

    public function household(): static
    {
        return $this->state(['user_id' => null]);
    }
}
