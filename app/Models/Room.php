<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property-read Collection<int, Task> $tasks
 */
#[Fillable(['name'])]
class Room extends Model
{
    public function dirtiness(): ?int
    {
        $totalWeight = $this->tasks->sum(fn (Task $task) => $task->weight->points());

        if ($totalWeight === 0) {
            return null;
        }

        return (int) round(100 * $this->tasks->sum(fn (Task $task) => $task->dirtiness() * $task->weight->points()) / $totalWeight);
    }

    /**
     * @return HasMany<Task, $this>
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
