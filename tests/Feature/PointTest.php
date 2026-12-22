<?php

namespace Tests\Feature;

use App\Enums\TaskWeight;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PointTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create(['name' => 'Anna']);
        $this->actingAs($this->user);
    }

    public function test_a_task_earns_points_for_its_weight_at_that_moment(): void
    {
        $task = Task::factory()->create(['weight' => TaskWeight::Heavy]);
        $this->assertTrue($task->complete($this->user, '2026-12-23'));

        $task->update(['weight' => TaskWeight::Light]);

        $this->assertSame(5, TaskCompletion::query()->sole()->points);
        $this->getJson(route('points.list'))->assertJsonPath('scores.0.total', 5);
    }

    public function test_history_without_points_counts_as_a_normal_task(): void
    {
        $this->addCompletion($this->user, '2026-12-23 09:00:00', null);

        $this->getJson(route('points.list'))->assertJsonPath('scores.0.total', 3);
    }

    public function test_points_are_counted_per_week_and_month_in_the_household_timezone(): void
    {
        $this->addCompletion($this->user, '2026-11-30 22:59:00', 1);
        $this->addCompletion($this->user, '2026-11-30 23:00:00', 1);
        $this->addCompletion($this->user, '2026-12-20 22:59:00', 1);
        $this->addCompletion($this->user, '2026-12-20 23:00:00', 1);

        $this->getJson(route('points.list'))
            ->assertJsonPath('scores.0.week', 1)
            ->assertJsonPath('scores.0.month', 3)
            ->assertJsonPath('scores.0.total', 4);
    }

    public function test_whoever_earned_most_this_week_comes_first(): void
    {
        $bob = User::factory()->create(['name' => 'Bob']);
        $this->addCompletion($this->user, '2026-12-01 12:00:00', 50);
        $this->addCompletion($bob, '2026-12-22 12:00:00', 3);

        $this->get(route('points.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Points')
            ->where('scores.0.name', 'Bob')
            ->where('scores.1.name', 'Anna'));
    }

    private function addCompletion(User $user, string $completedAt, ?int $points): void
    {
        TaskCompletion::create([
            'task_title' => 'Afwassen',
            'user_id' => $user->id,
            'user_name' => $user->name,
            'due_on' => '2026-12-23',
            'completed_at' => $completedAt,
            'points' => $points,
        ]);
    }
}
