<?php

namespace App\Models;

use App\Enums\ReminderType;
use Carbon\CarbonImmutable;
use Database\Factories\ReminderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property ReminderType $type
 * @property string|null $key
 * @property string|null $title
 * @property CarbonImmutable $remind_at
 * @property CarbonImmutable|null $dismissed_at
 */
#[Fillable(['type', 'key', 'title', 'remind_at', 'dismissed_at'])]
class Reminder extends Model
{
    /** @use HasFactory<ReminderFactory> */
    use HasFactory;

    private const int DAYS_TO_KEEP = 7;

    /**
     * @return list<array<string, mixed>>
     */
    public static function upcoming(): array
    {
        $reminders = self::query()
            ->whereNull('dismissed_at')
            ->where('remind_at', '<=', now()->addDay())
            ->orderBy('remind_at')
            ->orderBy('id')
            ->get();

        return array_values($reminders->map(fn (self $reminder) => [
            'id' => $reminder->id,
            'type' => $reminder->type,
            'title' => $reminder->title,
            'rings' => $reminder->type->rings(),
            'snoozeMinutes' => $reminder->type->snoozeMinutes(),
            'dueInMs' => (int) now()->diffInMilliseconds($reminder->remind_at),
        ])->all());
    }

    public function dismiss(): void
    {
        $this->update(['dismissed_at' => now()]);

        self::query()->where('dismissed_at', '<', now()->subDays(self::DAYS_TO_KEEP))->delete();
    }

    public function snooze(): void
    {
        $minutes = $this->type->snoozeMinutes() ?? abort(422);

        $this->update([
            'remind_at' => $this->remind_at->max(CarbonImmutable::now())->addMinutes($minutes),
            'dismissed_at' => null,
        ]);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => ReminderType::class,
            'remind_at' => 'immutable_datetime',
            'dismissed_at' => 'immutable_datetime',
        ];
    }
}
