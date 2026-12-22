<?php

namespace Tests\Feature;

use App\Models\Goal;
use App\Models\TaskCompletion;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoalTest extends TestCase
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

    public function test_a_points_goal_counts_from_the_day_it_was_set(): void
    {
        $this->addCompletion('2026-12-22 12:00:00', 5);
        $this->post(route('goals.store'), ['title' => 'Uit eten', 'user_id' => $this->user->id, 'target_points' => 6])->assertSessionHasNoErrors();
        $this->addCompletion('2026-12-24 12:00:00', 5);

        $goal = $this->overviewOf($this->user)['goals'][0];
        $this->assertSame(5, $goal['points']);
        $this->assertNull($goal['reachedAt']);

        $this->addCompletion('2026-12-25 12:00:00', 1);
        $this->assertSame('2026-12-25T12:00:00+00:00', $this->overviewOf($this->user)['goals'][0]['reachedAt']);

        TaskCompletion::query()->latest('id')->firstOrFail()->delete();
        $this->assertNull($this->overviewOf($this->user)['goals'][0]['reachedAt']);
    }

    public function test_a_household_goal_counts_the_points_of_everyone(): void
    {
        $this->post(route('goals.store'), ['title' => 'Pretpark', 'user_id' => null, 'target_points' => 6]);
        $this->addCompletion('2026-12-24 12:00:00', 3);
        $this->addCompletion('2026-12-24 13:00:00', 3, User::factory()->create());

        $this->assertNotNull($this->overviewOf(null)['goals'][0]['reachedAt']);
        $this->assertSame([], $this->overviewOf($this->user)['goals']);
    }

    public function test_a_goal_without_points_is_ticked_off_by_hand(): void
    {
        $this->post(route('goals.store'), ['title' => 'Marathon lopen', 'user_id' => $this->user->id]);
        $goal = Goal::query()->sole();

        $this->patch(route('goals.update', $goal), ['is_reached' => true])->assertRedirect();
        $this->assertNotNull($goal->refresh()->reached_at);

        $this->patch(route('goals.update', $goal), ['is_reached' => false]);
        $this->assertNull($goal->refresh()->reached_at);

        $this->delete(route('goals.destroy', $goal));
        $this->assertModelMissing($goal);
    }

    public function test_a_points_goal_cannot_be_ticked_off_by_hand(): void
    {
        $goal = Goal::create(['title' => 'Uit eten', 'target_points' => 5, 'starts_at' => now()]);

        $this->patch(route('goals.update', $goal), ['is_reached' => true])->assertUnprocessable();
    }

    public function test_achievements_follow_from_the_history(): void
    {
        foreach (range(10, 16) as $day) {
            $this->addCompletion("2026-12-{$day} 12:00:00", 1);
        }

        $this->assertSame('2026-12-10T12:00:00+00:00', $this->achievement('firstTask'));
        $this->assertSame('2026-12-16T12:00:00+00:00', $this->achievement('weekStreak'));
        $this->assertNull($this->achievement('tenTasks'));
        $this->assertNull($this->achievement('busyDay'));
        $this->assertNull($this->achievement('earlyBird'));

        foreach (range(1, 4) as $minute) {
            $this->addCompletion("2026-12-18 06:0{$minute}:00", 1);
        }
        $this->addCompletion('2026-12-18 12:00:00', 100);

        $this->assertSame('2026-12-18T12:00:00+00:00', $this->achievement('busyDay'));
        $this->assertSame('2026-12-18T06:03:00+00:00', $this->achievement('tenTasks'));
        $this->assertSame('2026-12-18T06:01:00+00:00', $this->achievement('earlyBird'));
        $this->assertSame('2026-12-18T12:00:00+00:00', $this->achievement('hundredPoints'));
    }

    public function test_a_missed_day_breaks_the_streak(): void
    {
        foreach ([10, 11, 12, 14, 15, 16, 17] as $day) {
            $this->addCompletion("2026-12-{$day} 12:00:00", 1);
        }

        $this->assertNull($this->achievement('weekStreak'));
    }

    public function test_the_widget_shows_the_personal_or_the_household_goals(): void
    {
        Goal::create(['title' => 'Pretpark', 'starts_at' => now()]);
        Goal::create(['title' => 'Marathon', 'user_id' => $this->user->id, 'starts_at' => now()]);
        $widget = Widget::factory()->for($this->user)->create(['type' => 'goals', 'settings' => ['shared' => false]]);

        $this->getJson(route('widgets.goals', $widget))->assertJsonPath('goals.0.title', 'Marathon');

        $this->patch(route('widgets.update', $widget), ['settings' => ['shared' => true]])->assertSessionHasNoErrors();
        $this->getJson(route('widgets.goals', $widget))->assertJsonPath('goals.0.title', 'Pretpark');
    }

    private function addCompletion(string $completedAt, int $points, ?User $user = null): void
    {
        $user ??= $this->user;

        TaskCompletion::create([
            'task_title' => 'Afwassen',
            'user_id' => $user->id,
            'user_name' => $user->name,
            'due_on' => '2026-12-23',
            'completed_at' => $completedAt,
            'points' => $points,
        ]);
    }

    private function achievement(string $key): ?string
    {
        return collect($this->overviewOf($this->user)['achievements'])->pluck('reachedAt', 'key')->get($key);
    }

    /**
     * @return array{goals: list<array{points: int, reachedAt: string|null}>, achievements: list<array{key: string, reachedAt: string|null}>}
     */
    private function overviewOf(?User $user): array
    {
        return collect($this->get(route('goals.index'))->inertiaProps('overviews'))
            ->firstOrFail(fn (array $overview) => $overview['profile']['id'] === $user?->id);
    }
}
