<?php

namespace App\Models;

use App\Enums\ReminderType;
use Carbon\CarbonImmutable;
use Database\Factories\PlantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property int $interval_days
 * @property CarbonImmutable $due_on
 */
#[Fillable(['name', 'interval_days', 'due_on'])]
class Plant extends Model
{
    /** @use HasFactory<PlantFactory> */
    use HasFactory;

    private const int REMIND_FROM_HOUR = 9;

    public static function remindDue(): void
    {
        $now = CarbonImmutable::now(config()->string('app.household_timezone'));
        $remindAt = $now->setTime(self::REMIND_FROM_HOUR, 0);
        $key = "plants:{$now->toDateString()}";

        if ($now->isBefore($remindAt) || Reminder::query()->where('key', $key)->exists()) {
            return;
        }

        $names = self::query()->due()->orderBy('name')->pluck('name');

        if ($names->isEmpty()) {
            return;
        }

        self::dismissReminders();
        Reminder::query()->firstOrCreate(['key' => $key], [
            'type' => ReminderType::Plants,
            'title' => Str::limit($names->join(', '), 200),
            'remind_at' => $remindAt->utc(),
        ]);
    }

    public static function dismissRemindersWhenDone(): void
    {
        if (self::query()->due()->doesntExist()) {
            self::dismissReminders();
        }
    }

    public function water(): void
    {
        $this->update(['due_on' => Task::today()->addDays($this->interval_days)]);
        self::dismissRemindersWhenDone();
    }

    public function daysUntilDue(): int
    {
        return (int) Task::today()->diffInDays($this->due_on);
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function due(Builder $query): void
    {
        $query->whereDate('due_on', '<=', Task::today()->toDateString());
    }

    private static function dismissReminders(): void
    {
        Reminder::query()
            ->where('type', ReminderType::Plants)
            ->whereNull('dismissed_at')
            ->update(['dismissed_at' => now()]);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'interval_days' => 'integer',
            'due_on' => 'immutable_date',
        ];
    }
}
