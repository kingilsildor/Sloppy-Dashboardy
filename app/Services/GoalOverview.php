<?php

namespace App\Services;

use App\Enums\Achievement;
use App\Models\Goal;
use App\Support\CompletionHistory;
use App\Support\Profile;

class GoalOverview
{
    /**
     * @return array{profile: array{id: int|null, name: string|null}, goals: list<array<string, mixed>>, achievements: list<array{key: string, reachedAt: string|null}>}
     */
    public function for(Profile $profile): array
    {
        $history = CompletionHistory::of($profile);

        $goals = Goal::query()->forProfile($profile)->orderBy('id')->get()
            ->map(fn (Goal $goal) => $this->summarizeGoal($goal, $history->since($goal->starts_at)))
            ->sortBy(fn (array $goal) => $goal['reachedAt'] !== null);

        return [
            'profile' => $profile->summary(),
            'goals' => array_values($goals->all()),
            'achievements' => array_map(fn (Achievement $achievement) => [
                'key' => $achievement->value,
                'reachedAt' => $achievement->reachedAt($history)?->toIso8601String(),
            ], Achievement::cases()),
        ];
    }

    /**
     * @return array{id: int, title: string, targetPoints: int|null, points: int, reachedAt: string|null}
     */
    private function summarizeGoal(Goal $goal, CompletionHistory $history): array
    {
        $reachedAt = $goal->target_points === null
            ? $goal->reached_at
            : $history->reachedPointsAt($goal->target_points);

        return [
            'id' => $goal->id,
            'title' => $goal->title,
            'targetPoints' => $goal->target_points,
            'points' => $history->points(),
            'reachedAt' => $reachedAt?->toIso8601String(),
        ];
    }
}
