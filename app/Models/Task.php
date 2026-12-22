<?php

namespace App\Models;

use App\Enums\TaskAssignment;
use App\Enums\TaskRecurrence;
use App\Enums\TaskWeight;
use Carbon\CarbonImmutable;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $title
 * @property TaskRecurrence $recurrence
 * @property int|null $interval_days
 * @property CarbonImmutable $due_on
 * @property TaskAssignment $assignment
 * @property TaskWeight $weight
 * @property int|null $assigned_user_id
 * @property int|null $room_id
 * @property-read Room|null $room
 * @property-read User|null $assignedUser
 * @property-read TaskCompletion|null $latestCompletion
 */
#[Fillable(['title', 'recurrence', 'interval_days', 'due_on', 'assignment', 'assigned_user_id', 'weight', 'room_id'])]
class Task extends Model
{
    /** @use HasFactory<TaskFactory> */
    use HasFactory;

    public static function today(): CarbonImmutable
    {
        return CarbonImmutable::parse(now(config()->string('app.household_timezone'))->toDateString());
    }

    public function daysUntilDue(): int
    {
        return (int) self::today()->diffInDays($this->due_on);
    }

    public function dirtiness(): float
    {
        return max(0.0, min(1.0, 1 - $this->daysUntilDue() / $this->recurrence->days($this->interval_days)));
    }

    public function isDoneForToday(): bool
    {
        return $this->daysUntilDue() > 0
            && $this->latestCompletion?->completed_at->gte(now(config()->string('app.household_timezone'))->startOfDay());
    }

    /**
     * @param  Collection<int, User>  $members
     */
    public function assignee(Collection $members): ?User
    {
        return match ($this->assignment) {
            TaskAssignment::Person => $this->assignedUser,
            TaskAssignment::Rotation => $this->memberWhoseTurnItIs($members),
            TaskAssignment::Anyone => null,
        };
    }

    public function complete(User $performer, string $expectedDueOn): bool
    {
        return DB::transaction(function () use ($performer, $expectedDueOn) {
            $task = self::query()->lockForUpdate()->find($this->id);

            if ($task === null || $task->due_on->toDateString() !== $expectedDueOn || $task->isDoneForToday()) {
                return false;
            }

            $task->completions()->create([
                'task_title' => $task->title,
                'user_id' => $performer->id,
                'user_name' => $performer->name,
                'due_on' => $task->due_on,
                'completed_at' => now(),
                'points' => $task->weight->points(),
            ]);

            return $task->update([
                'due_on' => $task->recurrence->nextDueOn($task->due_on, self::today(), $task->interval_days),
            ]);
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return HasMany<TaskCompletion, $this>
     */
    public function completions(): HasMany
    {
        return $this->hasMany(TaskCompletion::class);
    }

    /**
     * @return HasOne<TaskCompletion, $this>
     */
    public function latestCompletion(): HasOne
    {
        return $this->completions()->one()->latestOfMany();
    }

    /**
     * @param  Collection<int, User>  $members
     */
    private function memberWhoseTurnItIs(Collection $members): ?User
    {
        $latestCompletionIds = $this->completions()
            ->whereNotNull('user_id')
            ->groupBy('user_id')
            ->selectRaw('user_id, max(id) as latest_id')
            ->pluck('latest_id', 'user_id');

        return $members
            ->sortBy(fn (User $member) => [$latestCompletionIds[$member->id] ?? 0, $member->id])
            ->first();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'recurrence' => TaskRecurrence::class,
            'interval_days' => 'integer',
            'due_on' => 'immutable_date',
            'assignment' => TaskAssignment::class,
            'weight' => TaskWeight::class,
        ];
    }
}
