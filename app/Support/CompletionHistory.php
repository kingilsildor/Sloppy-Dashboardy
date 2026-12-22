<?php

namespace App\Support;

use App\Models\TaskCompletion;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

final readonly class CompletionHistory
{
    /**
     * @param  Collection<int, TaskCompletion>  $completions
     */
    private function __construct(private Collection $completions) {}

    public static function of(Profile $profile): self
    {
        return new self(TaskCompletion::query()
            ->when($profile->user, fn ($query) => $query->where('user_id', $profile->user?->id))
            ->orderBy('completed_at')
            ->orderBy('id')
            ->get()
            ->toBase());
    }

    public function since(CarbonImmutable $moment): self
    {
        return new self($this->completions
            ->filter(fn (TaskCompletion $completion) => $completion->completed_at->gte($moment))
            ->values());
    }

    public function points(): int
    {
        return (int) $this->completions->sum(fn (TaskCompletion $completion) => $completion->earnedPoints());
    }

    public function reachedTasksAt(int $amount): ?CarbonImmutable
    {
        return $this->completions->get($amount - 1)?->completed_at;
    }

    public function reachedPointsAt(int $target): ?CarbonImmutable
    {
        $points = 0;

        foreach ($this->completions as $completion) {
            $points += $completion->earnedPoints();

            if ($points >= $target) {
                return $completion->completed_at;
            }
        }

        return null;
    }

    public function reachedTasksOnOneDayAt(int $amount): ?CarbonImmutable
    {
        return $this->byDay()
            ->first(fn (Collection $day) => $day->count() >= $amount)
            ?->get($amount - 1)
            ?->completed_at;
    }

    public function reachedDaysInARowAt(int $amount): ?CarbonImmutable
    {
        $streak = 0;
        $previousDay = null;

        foreach ($this->byDay() as $day => $completions) {
            $streak = $previousDay === CarbonImmutable::parse($day)->subDay()->toDateString() ? $streak + 1 : 1;
            $previousDay = $day;

            if ($streak >= $amount) {
                return $completions->first()?->completed_at;
            }
        }

        return null;
    }

    public function firstBeforeHourAt(int $hour): ?CarbonImmutable
    {
        return $this->completions
            ->first(fn (TaskCompletion $completion) => in_array($this->localTime($completion)->hour, range(5, $hour - 1), true))
            ?->completed_at;
    }

    /**
     * @return Collection<string, Collection<int, TaskCompletion>>
     */
    private function byDay(): Collection
    {
        return $this->completions
            ->groupBy(fn (TaskCompletion $completion) => $this->localTime($completion)->toDateString());
    }

    private function localTime(TaskCompletion $completion): CarbonImmutable
    {
        return $completion->completed_at->setTimezone(config()->string('app.household_timezone'));
    }
}
