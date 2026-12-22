<?php

namespace App\Services;

use App\Models\Accident;
use App\Models\Task;
use App\Support\Profile;
use Carbon\CarbonImmutable;

class AccidentCounter
{
    public function reset(Profile $profile): void
    {
        $isCountedToday = Accident::query()
            ->forProfile($profile)
            ->whereDate('occurred_on', Task::today()->toDateString())
            ->exists();

        if (! $isCountedToday) {
            Accident::create(['user_id' => $profile->user?->id, 'occurred_on' => Task::today()]);
        }
    }

    /**
     * @return array{profile: array{id: int|null, name: string|null}, days: int|null, record: int|null}
     */
    public function summarize(Profile $profile): array
    {
        $dates = Accident::query()->forProfile($profile)->orderBy('occurred_on')->get()
            ->toBase()
            ->map(fn (Accident $accident) => $accident->occurred_on);

        $periods = $dates->map(fn (CarbonImmutable $date, int $index) => (int) $date->diffInDays($dates->get($index + 1, Task::today())));

        return [
            'profile' => $profile->summary(),
            'days' => $periods->last(),
            'record' => $periods->max(),
        ];
    }
}
