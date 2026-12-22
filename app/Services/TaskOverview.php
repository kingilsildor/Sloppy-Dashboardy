<?php

namespace App\Services;

use App\Models\Room;
use App\Models\Task;
use App\Models\TaskCompletion;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TaskOverview
{
    private const int RECENT_COMPLETIONS = 10;

    /** @var Collection<int, User> */
    private readonly Collection $members;

    public function __construct()
    {
        $this->members = User::query()->orderBy('id')->get(['id', 'name']);
    }

    /**
     * @return list<array{id: int, name: string}>
     */
    public function members(): array
    {
        return array_values($this->members->map($this->summarizeMember(...))->all());
    }

    /**
     * @return list<array{id: int, name: string, dirtiness: int|null}>
     */
    public function rooms(): array
    {
        return array_values(Room::query()->with('tasks')->orderBy('name')->get()->map(fn (Room $room) => [
            'id' => $room->id,
            'name' => $room->name,
            'dirtiness' => $room->dirtiness(),
        ])->all());
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function allTasks(): array
    {
        return $this->summarizeTasks(Task::query());
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function openTasks(): array
    {
        return $this->summarizeTasks(Task::query()->whereDate('due_on', '<=', Task::today()->toDateString()));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function recentCompletions(): array
    {
        return $this->summarizeCompletions(TaskCompletion::query()->limit(self::RECENT_COMPLETIONS));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function completionsOfToday(): array
    {
        $startOfDay = now(config()->string('app.household_timezone'))->startOfDay()->utc();

        return $this->summarizeCompletions(TaskCompletion::query()->where('completed_at', '>=', $startOfDay));
    }

    /**
     * @param  Builder<Task>  $query
     * @return list<array<string, mixed>>
     */
    private function summarizeTasks(Builder $query): array
    {
        $tasks = $query->with(['assignedUser', 'latestCompletion', 'room'])->orderBy('due_on')->orderBy('title')->get();

        return array_values($tasks->map(function (Task $task) {
            $assignee = $task->assignee($this->members);

            return [
                'id' => $task->id,
                'title' => $task->title,
                'recurrence' => $task->recurrence,
                'intervalDays' => $task->interval_days,
                'dueOn' => $task->due_on->toDateString(),
                'daysUntilDue' => $task->daysUntilDue(),
                'isDoneForToday' => $task->isDoneForToday(),
                'assignment' => $task->assignment,
                'weight' => $task->weight,
                'room' => $task->room?->only(['id', 'name']),
                'assignee' => $assignee ? $this->summarizeMember($assignee) : null,
            ];
        })->all());
    }

    /**
     * @param  Builder<TaskCompletion>  $query
     * @return list<array<string, mixed>>
     */
    private function summarizeCompletions(Builder $query): array
    {
        $completions = $query->with(['task.latestCompletion', 'user'])->latest('id')->get();

        return array_values($completions->map(fn (TaskCompletion $completion) => [
            'id' => $completion->id,
            'title' => $completion->task_title,
            'performer' => $completion->user->name ?? $completion->user_name,
            'completedAt' => $completion->completed_at->toIso8601String(),
            'canBeUndone' => $completion->canBeUndone(),
        ])->all());
    }

    /**
     * @return array{id: int, name: string}
     */
    private function summarizeMember(User $member): array
    {
        return ['id' => $member->id, 'name' => $member->name];
    }
}
