<?php

namespace App\Models;

use App\Concerns\BelongsToProfile;
use App\Support\Profile;
use Carbon\CarbonImmutable;
use Database\Factories\TodoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $title
 * @property CarbonImmutable|null $completed_at
 * @property-read User|null $user
 */
#[Fillable(['user_id', 'title', 'completed_at'])]
class Todo extends Model
{
    /** @use HasFactory<TodoFactory> */
    use BelongsToProfile, HasFactory;

    /**
     * @return list<array{id: int, title: string, isDone: bool}>
     */
    public static function currentFor(Profile $profile): array
    {
        $startOfDay = now(config()->string('app.household_timezone'))->startOfDay()->utc();

        $todos = self::query()
            ->forProfile($profile)
            ->where(fn (Builder $query) => $query->whereNull('completed_at')->orWhere('completed_at', '>=', $startOfDay))
            ->orderBy('id')
            ->get();

        return array_values($todos
            ->sortBy(fn (self $todo) => $todo->completed_at !== null)
            ->map(fn (self $todo) => [
                'id' => $todo->id,
                'title' => $todo->title,
                'isDone' => $todo->completed_at !== null,
            ])
            ->all());
    }

    public function markAs(bool $isDone): void
    {
        $this->update(['completed_at' => $isDone ? $this->completed_at ?? now() : null]);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'completed_at' => 'immutable_datetime',
        ];
    }
}
