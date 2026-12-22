<?php

namespace Tests\Feature;

use App\Enums\TaskAssignment;
use App\Enums\TaskRecurrence;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Widget $widget;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create(['name' => 'Anna']);
        $this->widget = Widget::factory()->for($this->user)->create(['type' => 'tasks', 'settings' => ['shared' => true]]);
        $this->actingAs($this->user);
    }

    public function test_everyone_sees_the_same_tasks(): void
    {
        Task::factory()->create(['title' => 'Afwassen']);

        foreach ([$this->user, User::factory()->create()] as $user) {
            $this->actingAs($user)
                ->get(route('tasks.index'))
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Tasks')
                    ->has('tasks', 1)
                    ->where('tasks.0.title', 'Afwassen')
                    ->where('members.0', ['id' => $this->user->id, 'name' => 'Anna']));
        }
    }

    public function test_tasks_can_be_added_changed_and_removed(): void
    {
        $this->post(route('tasks.store'), $this->input(['recurrence' => 'interval', 'interval_days' => 3]))->assertSessionHasNoErrors();

        $task = Task::query()->sole();
        $this->assertSame(3, $task->interval_days);

        $this->patch(route('tasks.update', $task), $this->input([
            'title' => 'Stofzuigen',
            'interval_days' => 3,
            'assignment' => 'person',
            'assigned_user_id' => $this->user->id,
        ]))->assertSessionHasNoErrors();

        $task->refresh();
        $this->assertSame('Stofzuigen', $task->title);
        $this->assertNull($task->interval_days);
        $this->assertSame($this->user->id, $task->assigned_user_id);

        $this->delete(route('tasks.destroy', $task))->assertRedirect();
        $this->assertModelMissing($task);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('invalidInput')]
    public function test_invalid_tasks_are_rejected(array $input, string $field): void
    {
        $this->post(route('tasks.store'), $this->input($input))->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('tasks');
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidInput(): array
    {
        return [
            'no title' => [['title' => ''], 'title'],
            'unknown recurrence' => [['recurrence' => 'yearly'], 'recurrence'],
            'no interval' => [['recurrence' => 'interval'], 'interval_days'],
            'interval too short' => [['recurrence' => 'interval', 'interval_days' => 1], 'interval_days'],
            'unknown weight' => [['weight' => 'enormous'], 'weight'],
            'invalid date' => [['due_on' => '23-12-2026'], 'due_on'],
            'nobody assigned' => [['assignment' => 'person'], 'assigned_user_id'],
            'unknown person' => [['assignment' => 'person', 'assigned_user_id' => 999], 'assigned_user_id'],
        ];
    }

    #[DataProvider('schedules')]
    public function test_completing_a_task_plans_the_next_time(TaskRecurrence $recurrence, ?int $intervalDays, string $dueOn, string $nextDueOn): void
    {
        $task = Task::factory()->create(['recurrence' => $recurrence, 'interval_days' => $intervalDays, 'due_on' => $dueOn]);

        $this->complete($task, $this->user);

        $this->assertSame($nextDueOn, $task->refresh()->due_on->toDateString());
    }

    /**
     * @return array<string, array{TaskRecurrence, int|null, string, string}>
     */
    public static function schedules(): array
    {
        return [
            'daily on time' => [TaskRecurrence::Daily, null, '2026-12-23', '2026-12-24'],
            'daily too late' => [TaskRecurrence::Daily, null, '2026-12-20', '2026-12-24'],
            'weekly on time' => [TaskRecurrence::Weekly, null, '2026-12-23', '2026-12-30'],
            'weekly too late keeps the weekday' => [TaskRecurrence::Weekly, null, '2026-12-21', '2026-12-28'],
            'weekly several weeks too late' => [TaskRecurrence::Weekly, null, '2026-12-02', '2026-12-30'],
            'weekly too early skips the planned day' => [TaskRecurrence::Weekly, null, '2026-12-25', '2027-01-01'],
            'interval on time' => [TaskRecurrence::Interval, 3, '2026-12-23', '2026-12-26'],
            'interval too late counts from today' => [TaskRecurrence::Interval, 3, '2026-12-20', '2026-12-26'],
        ];
    }

    public function test_tasks_are_too_late_from_the_day_after_the_due_date(): void
    {
        Task::factory()->create(['due_on' => '2026-12-21']);
        Task::factory()->create(['due_on' => '2026-12-23']);
        Task::factory()->create(['due_on' => '2026-12-24']);

        $this->getJson(route('widgets.tasks', $this->widget))
            ->assertJsonCount(2, 'tasks')
            ->assertJsonPath('tasks.0.daysUntilDue', -2)
            ->assertJsonPath('tasks.1.daysUntilDue', 0);
    }

    public function test_the_day_follows_the_clock_of_the_household(): void
    {
        $this->travelTo('2026-12-23 22:30:00');
        $task = Task::factory()->create(['due_on' => '2026-12-23']);
        $this->getJson(route('widgets.tasks', $this->widget))->assertJsonPath('tasks.0.daysUntilDue', 0);

        $this->travelTo('2026-12-23 23:30:00');
        $this->getJson(route('widgets.tasks', $this->widget))->assertJsonPath('tasks.0.daysUntilDue', -1);

        $this->complete($task, $this->user);
        $this->assertSame('2026-12-25', $task->refresh()->due_on->toDateString());
        $this->getJson(route('widgets.tasks', $this->widget))->assertJsonCount(1, 'completions');

        $this->travelTo('2026-12-24 23:30:00');
        $this->getJson(route('widgets.tasks', $this->widget))->assertJsonCount(0, 'completions');
    }

    public function test_the_chosen_person_is_recorded_instead_of_the_logged_in_user(): void
    {
        $bob = User::factory()->create(['name' => 'Bob']);
        $task = Task::factory()->create(['title' => 'Afwassen']);

        $this->complete($task, $bob);

        $completion = TaskCompletion::query()->sole();
        $this->assertSame($bob->id, $completion->user_id);
        $this->assertSame('Bob', $completion->user_name);
        $this->assertSame('Afwassen', $completion->task_title);
        $this->assertTrue($completion->completed_at->equalTo('2026-12-23 12:00:00'));
    }

    public function test_a_performer_is_required(): void
    {
        $task = Task::factory()->create();

        $this->post(route('tasks.completions.store', $task), ['due_on' => '2026-12-23'])->assertSessionHasErrors('user_id');

        $this->assertDatabaseEmpty('task_completions');
    }

    public function test_a_task_is_not_completed_twice_from_an_outdated_screen(): void
    {
        $task = Task::factory()->create();

        $this->complete($task, $this->user);
        $this->complete($task, $this->user);
        $this->complete($task->refresh(), $this->user);

        $this->assertDatabaseCount('task_completions', 1);
        $this->assertSame('2026-12-24', $task->refresh()->due_on->toDateString());
    }

    public function test_the_turn_goes_to_whoever_did_it_longest_ago(): void
    {
        $bob = User::factory()->create();
        $carla = User::factory()->create();
        $task = Task::factory()->create(['assignment' => TaskAssignment::Rotation]);

        $this->assertTurn($this->user);

        $this->complete($task, $this->user);
        $this->assertTurn($bob);

        $this->travel(1)->days();
        $this->complete($task->refresh(), $carla);
        $this->assertTurn($bob);

        $this->travel(1)->days();
        $this->complete($task->refresh(), $bob);
        $this->assertTurn($this->user);

        $this->undoLatest();
        $this->assertTurn($bob);

        $bob->delete();
        $this->assertTurn($this->user);
    }

    public function test_the_widget_shows_the_personal_or_the_household_tasks(): void
    {
        $bob = User::factory()->create();
        $own = Task::factory()->create(['title' => 'Eigen', 'assignment' => TaskAssignment::Person, 'assigned_user_id' => $this->user->id]);
        $turn = Task::factory()->create(['title' => 'Om de beurt', 'assignment' => TaskAssignment::Rotation]);
        Task::factory()->create(['title' => 'Van Bob', 'assignment' => TaskAssignment::Person, 'assigned_user_id' => $bob->id]);
        $anyone = Task::factory()->create(['title' => 'Wie tijd heeft']);

        $this->getJson(route('widgets.tasks', $this->widget))->assertJsonCount(4, 'tasks')->assertJsonPath('profile.id', null);

        $this->patch(route('widgets.update', $this->widget), ['settings' => ['shared' => false]])->assertSessionHasNoErrors();
        $this->getJson(route('widgets.tasks', $this->widget))
            ->assertJsonCount(2, 'tasks')
            ->assertJsonPath('tasks.0.id', $own->id)
            ->assertJsonPath('tasks.1.id', $turn->id)
            ->assertJsonPath('profile.id', $this->user->id);

        $this->complete($turn, $this->user);
        $this->complete($anyone, $bob);
        $this->getJson(route('widgets.tasks', $this->widget))
            ->assertJsonCount(1, 'tasks')
            ->assertJsonCount(1, 'completions')
            ->assertJsonPath('completions.0.title', 'Om de beurt');
    }

    public function test_existing_task_widgets_keep_showing_the_household(): void
    {
        $this->widget->update(['settings' => []]);

        (require database_path('migrations/2026_12_23_030000_add_scope_to_task_widgets.php'))->up();

        $this->assertSame(['shared' => true], $this->widget->refresh()->settings);
    }

    public function test_a_completion_can_be_undone(): void
    {
        $task = Task::factory()->create(['due_on' => '2026-12-21']);
        $this->complete($task, $this->user);

        $this->undoLatest();

        $this->assertDatabaseEmpty('task_completions');
        $this->assertSame('2026-12-21', $task->refresh()->due_on->toDateString());
    }

    public function test_only_the_latest_completion_of_a_task_can_be_undone(): void
    {
        $task = Task::factory()->create();
        $this->complete($task, $this->user);
        $first = TaskCompletion::query()->sole();

        $this->travel(1)->days();
        $this->complete($task->refresh(), $this->user);

        $this->delete(route('tasks.completions.destroy', $first))->assertRedirect();

        $this->assertDatabaseCount('task_completions', 2);
        $this->assertSame('2026-12-25', $task->refresh()->due_on->toDateString());
    }

    public function test_history_survives_changes_to_the_task_and_the_account(): void
    {
        $bob = User::factory()->create(['name' => 'Bob']);
        $task = Task::factory()->create(['title' => 'Afwassen']);
        $this->complete($task, $bob);

        $task->update(['title' => 'Vaatwasser']);
        $this->delete(route('tasks.destroy', $task));
        $bob->delete();

        $this->get(route('tasks.index'))->assertInertia(fn (Assert $page) => $page
            ->has('tasks', 0)
            ->has('completions', 1)
            ->where('completions.0.title', 'Afwassen')
            ->where('completions.0.performer', 'Bob')
            ->where('completions.0.completedAt', '2026-12-23T12:00:00+00:00')
            ->where('completions.0.canBeUndone', false));
    }

    public function test_removed_tasks_return_to_the_previous_page(): void
    {
        $task = Task::factory()->create();
        $task->delete();

        $this->from(route('dashboard'))->withHeader('X-Inertia', 'true');

        $this->complete($task, $this->user)->assertRedirect(route('dashboard'));
        $this->patch(route('tasks.update', $task), $this->input())->assertStatus(303)->assertRedirect(route('dashboard'));
        $this->delete(route('tasks.destroy', $task))->assertStatus(303)->assertRedirect(route('dashboard'));
        $this->delete(route('tasks.completions.destroy', 999))->assertStatus(303)->assertRedirect(route('dashboard'));
    }

    public function test_guests_have_no_access(): void
    {
        $task = Task::factory()->create();
        $this->complete($task, $this->user);
        $completion = TaskCompletion::query()->sole();
        auth()->logout();

        $this->get(route('tasks.index'))->assertRedirect(route('login'));
        $this->getJson(route('widgets.tasks', $this->widget))->assertUnauthorized();
        $this->post(route('tasks.store'), $this->input())->assertRedirect(route('login'));
        $this->patch(route('tasks.update', $task), $this->input())->assertRedirect(route('login'));
        $this->delete(route('tasks.destroy', $task))->assertRedirect(route('login'));
        $this->complete($task->refresh(), $this->user)->assertRedirect(route('login'));
        $this->delete(route('tasks.completions.destroy', $completion))->assertRedirect(route('login'));

        $this->assertDatabaseCount('tasks', 1);
        $this->assertDatabaseCount('task_completions', 1);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function input(array $overrides = []): array
    {
        return [
            'title' => 'Afwassen',
            'recurrence' => 'daily',
            'due_on' => '2026-12-23',
            'weight' => 'normal',
            'assignment' => 'anyone',
            ...$overrides,
        ];
    }

    /**
     * @return TestResponse<Response>
     */
    private function complete(Task $task, User $performer): TestResponse
    {
        return $this->post(route('tasks.completions.store', $task), [
            'user_id' => $performer->id,
            'due_on' => $task->due_on->toDateString(),
        ]);
    }

    private function undoLatest(): void
    {
        $this->delete(route('tasks.completions.destroy', TaskCompletion::query()->max('id')))->assertRedirect();
    }

    private function assertTurn(User $user): void
    {
        $this->get(route('tasks.index'))->assertInertia(fn (Assert $page) => $page
            ->where('tasks.0.assignee.id', $user->id));
    }
}
