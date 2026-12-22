<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\SkillPractice;
use App\Models\User;
use App\Support\Profile;
use App\Support\SkillLevel;

class SkillOverview
{
    private const int RECENT_PRACTICES = 10;

    /**
     * @return array{profile: array{id: int|null, name: string|null}, skills: list<array<string, mixed>>, practices: list<array<string, mixed>>, members: list<array{id: int, name: string}>}
     */
    public function for(Profile $profile): array
    {
        $skills = Skill::query()->forProfile($profile)->withSum('practices', 'minutes')->orderBy('name')->orderBy('id')->get();

        $practices = SkillPractice::query()
            ->whereIn('skill_id', $skills->modelKeys())
            ->with('skill')
            ->latest('practiced_at')
            ->latest('id')
            ->limit(self::RECENT_PRACTICES)
            ->get();

        return [
            'profile' => $profile->summary(),
            'skills' => array_values($skills->map($this->summarizeSkill(...))->all()),
            'practices' => array_values($practices->map($this->summarizePractice(...))->all()),
            'members' => array_values(User::query()->orderBy('id')->get()->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
            ])->all()),
        ];
    }

    /**
     * @return array{id: int, name: string, isShared: bool, minutes: int, level: int, minutesReached: int, minutesNeeded: int}
     */
    private function summarizeSkill(Skill $skill): array
    {
        $minutes = (int) $skill->getAttribute('practices_sum_minutes');
        $level = SkillLevel::fromMinutes($minutes);

        return [
            'id' => $skill->id,
            'name' => $skill->name,
            'isShared' => $skill->user_id === null,
            'minutes' => $minutes,
            'level' => $level->number,
            'minutesReached' => $level->minutesReached,
            'minutesNeeded' => $level->minutesNeeded,
        ];
    }

    /**
     * @return array{id: int, skill: string, performer: string, minutes: int, practicedAt: string}
     */
    private function summarizePractice(SkillPractice $practice): array
    {
        return [
            'id' => $practice->id,
            'skill' => $practice->skill->name,
            'performer' => $practice->user_name,
            'minutes' => $practice->minutes,
            'practicedAt' => $practice->practiced_at->toIso8601String(),
        ];
    }
}
