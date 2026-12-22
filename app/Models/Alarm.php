<?php

namespace App\Models;

use App\Enums\ReminderType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $title
 * @property string $time
 * @property list<int> $weekdays
 * @property bool $is_enabled
 * @property CarbonImmutable $next_at
 */
#[Fillable(['title', 'time', 'weekdays', 'is_enabled'])]
class Alarm extends Model
{
    public static function ringDue(): void
    {
        self::query()
            ->where('is_enabled', true)
            ->where('next_at', '<=', now())
            ->get()
            ->each(fn (self $alarm) => $alarm->ring());
    }

    public function schedule(): void
    {
        $now = CarbonImmutable::now(config()->string('app.household_timezone'));

        $this->next_at = collect(range(0, 7))
            ->map(fn (int $days) => $now->addDays($days)->setTimeFromTimeString($this->time))
            ->firstOrFail(fn (CarbonImmutable $moment) => $moment->isAfter($now)
                && ($this->weekdays === [] || in_array($moment->dayOfWeekIso, $this->weekdays, true)))
            ->utc();
    }

    public function dismissReminders(): void
    {
        Reminder::query()
            ->where('key', 'like', "alarm:{$this->id}:%")
            ->whereNull('dismissed_at')
            ->update(['dismissed_at' => now()]);
    }

    private function ring(): void
    {
        $key = "alarm:{$this->id}:{$this->next_at->timestamp}";

        if (Reminder::query()->where('key', $key)->doesntExist()) {
            $this->dismissReminders();
        }

        Reminder::query()->firstOrCreate(['key' => $key], [
            'type' => ReminderType::Alarm,
            'title' => trim("{$this->time} {$this->title}"),
            'remind_at' => $this->next_at,
        ]);

        $this->is_enabled = $this->weekdays !== [];
        $this->schedule();
        $this->save();
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weekdays' => 'array',
            'is_enabled' => 'boolean',
            'next_at' => 'immutable_datetime',
        ];
    }
}
