<?php

namespace Tests\Feature;

use App\Enums\TaskRecurrence;
use App\Enums\TaskWeight;
use App\Models\Room;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_rooms_can_be_added_renamed_and_removed(): void
    {
        $this->post(route('rooms.store'), ['name' => 'Keuken'])->assertSessionHasNoErrors();
        $this->post(route('rooms.store'), ['name' => 'Keuken'])->assertSessionHasErrors('name');

        $room = Room::query()->sole();
        $this->patch(route('rooms.update', $room), ['name' => 'Keuken'])->assertSessionHasNoErrors();
        $this->patch(route('rooms.update', $room), ['name' => 'Bijkeuken'])->assertSessionHasNoErrors();
        $this->assertSame('Bijkeuken', $room->refresh()->name);

        $this->delete(route('rooms.destroy', $room))->assertRedirect();
        $this->assertModelMissing($room);
    }

    public function test_tasks_and_history_survive_the_removal_of_a_room(): void
    {
        $room = Room::create(['name' => 'Keuken']);
        $task = Task::factory()->create(['room_id' => $room->id]);
        $task->complete($this->user, $task->due_on->toDateString());

        $this->delete(route('rooms.destroy', $room));

        $this->assertNull($task->refresh()->room_id);
        $this->assertSame(1, TaskCompletion::query()->count());
    }

    public function test_a_task_belongs_to_a_room(): void
    {
        $room = Room::create(['name' => 'Keuken']);
        $input = ['title' => 'Afwassen', 'recurrence' => 'daily', 'due_on' => '2026-12-23', 'weight' => 'normal', 'assignment' => 'anyone'];

        $this->post(route('tasks.store'), [...$input, 'room_id' => $room->id])->assertSessionHasNoErrors();
        $this->get(route('rooms.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Rooms')
            ->where('tasks.0.room', ['id' => $room->id, 'name' => 'Keuken']));

        $this->patch(route('tasks.update', Task::query()->sole()), [...$input, 'room_id' => ''])->assertSessionHasNoErrors();
        $this->assertNull(Task::query()->sole()->room_id);

        $this->post(route('tasks.store'), [...$input, 'room_id' => 999])->assertSessionHasErrors('room_id');
    }

    #[DataProvider('dirtiness')]
    public function test_a_room_gets_dirtier_until_the_task_is_due(TaskRecurrence $recurrence, ?int $intervalDays, string $dueOn, int $dirtiness): void
    {
        $this->addTask(['recurrence' => $recurrence, 'interval_days' => $intervalDays, 'due_on' => $dueOn]);

        $this->getJson(route('rooms.list'))->assertJsonPath('0.dirtiness', $dirtiness);
    }

    /**
     * @return array<string, array{TaskRecurrence, int|null, string, int}>
     */
    public static function dirtiness(): array
    {
        return [
            'daily, just done' => [TaskRecurrence::Daily, null, '2026-12-24', 0],
            'daily, due' => [TaskRecurrence::Daily, null, '2026-12-23', 100],
            'weekly, just done' => [TaskRecurrence::Weekly, null, '2026-12-30', 0],
            'weekly, planned further ahead' => [TaskRecurrence::Weekly, null, '2027-01-20', 0],
            'interval, halfway' => [TaskRecurrence::Interval, 10, '2026-12-28', 50],
            'interval, too late' => [TaskRecurrence::Interval, 10, '2026-12-01', 100],
        ];
    }

    public function test_heavy_tasks_count_more(): void
    {
        $this->addTask(['due_on' => '2026-12-23', 'weight' => TaskWeight::Heavy]);
        $this->addTask(['due_on' => '2026-12-24', 'weight' => TaskWeight::Light]);

        $this->getJson(route('rooms.list'))->assertJsonPath('0.dirtiness', 83);
    }

    public function test_a_room_without_tasks_has_no_dirtiness(): void
    {
        Room::create(['name' => 'Zolder']);

        $this->getJson(route('rooms.list'))->assertJsonPath('0.dirtiness', null);
    }

    public function test_guests_have_no_access(): void
    {
        auth()->logout();

        $this->get(route('rooms.index'))->assertRedirect(route('login'));
        $this->getJson(route('rooms.list'))->assertUnauthorized();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function addTask(array $attributes): void
    {
        Task::factory()->create(['room_id' => Room::query()->firstOrCreate(['name' => 'Keuken'])->id, ...$attributes]);
    }
}
