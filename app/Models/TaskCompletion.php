<?php

namespace App\Models;

use App\Enums\TaskWeight;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int|null $task_id
 * @property string $task_title
 * @property int|null $user_id
 * @property string $user_name
 * @property CarbonImmutable $due_on
 * @property CarbonImmutable $completed_at
 * @property int|null $points
 * @property-read Task|null $task
 * @property-read User|null $user
 */
#[Fillable(['task_title', 'user_id', 'user_name', 'due_on', 'completed_at', 'points'])]
class TaskCompletion extends Model
{
    public $timestamps = false;

    public function earnedPoints(): int
    {
        return $this->points ?? TaskWeight::Normal->points();
    }

    public function canBeUndone(): bool
    {
        return $this->task?->latestCompletion?->is($this) ?? false;
    }

    public function undo(): bool
    {
        return DB::transaction(function () {
            if (! $this->canBeUndone()) {
                return false;
            }

            $this->task?->update(['due_on' => $this->due_on]);

            return (bool) $this->delete();
        });
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'due_on' => 'immutable_date',
            'completed_at' => 'immutable_datetime',
        ];
    }
}
