import type { Profile } from '@/types/profiles';

export type Goal = {
    id: number;
    title: string;
    targetPoints: number | null;
    points: number;
    reachedAt: string | null;
};

export type AchievementKey =
    | 'firstTask'
    | 'tenTasks'
    | 'fiftyTasks'
    | 'twoHundredTasks'
    | 'hundredPoints'
    | 'thousandPoints'
    | 'busyDay'
    | 'weekStreak'
    | 'earlyBird';

export type Achievement = {
    key: AchievementKey;
    reachedAt: string | null;
};

export type GoalOverview = {
    profile: Profile;
    goals: Goal[];
    achievements: Achievement[];
};
