<?php

namespace Database\Factories;

use App\Enums\TaskAssignment;
use App\Enums\TaskRecurrence;
use App\Enums\TaskWeight;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'recurrence' => TaskRecurrence::Daily,
            'interval_days' => null,
            'due_on' => Task::today(),
            'assignment' => TaskAssignment::Anyone,
            'assigned_user_id' => null,
            'weight' => TaskWeight::Normal,
        ];
    }
}
