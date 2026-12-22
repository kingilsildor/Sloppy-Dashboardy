<?php

namespace App\Services;

use App\Enums\TaskWeight;
use App\Models\TaskCompletion;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class Scoreboard
{
    /**
     * @return list<array{id: int, name: string, week: int, month: int, total: int}>
     */
    public function scores(): array
    {
        $now = now(config()->string('app.household_timezone'));
        $week = $this->pointsSince($now->copy()->startOfWeek(CarbonInterface::MONDAY));
        $month = $this->pointsSince($now->copy()->startOfMonth());
        $total = $this->pointsSince(null);

        return array_values(User::query()->orderBy('id')->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'week' => $week->get($user->id, 0),
                'month' => $month->get($user->id, 0),
                'total' => $total->get($user->id, 0),
            ])
            ->sortByDesc(fn (array $score) => [$score['week'], $score['total']])
            ->all());
    }

    /**
     * @return Collection<int, int>
     */
    private function pointsSince(?CarbonInterface $since): Collection
    {
        return TaskCompletion::query()
            ->whereNotNull('user_id')
            ->when($since, fn ($query) => $query->where('completed_at', '>=', $since?->copy()->utc()))
            ->groupBy('user_id')
            ->selectRaw('user_id, sum(coalesce(points, ?)) as earned', [TaskWeight::Normal->points()])
            ->pluck('earned', 'user_id')
            ->map(fn (mixed $earned) => (int) $earned);
    }
}
