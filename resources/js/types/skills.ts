import type { Profile } from '@/types/profiles';
import type { HouseholdMember } from '@/types/tasks';

export type Skill = {
    id: number;
    name: string;
    isShared: boolean;
    minutes: number;
    level: number;
    minutesReached: number;
    minutesNeeded: number;
};

export type SkillPractice = {
    id: number;
    skill: string;
    performer: string;
    minutes: number;
    practicedAt: string;
};

export type SkillOverview = {
    profile: Profile;
    skills: Skill[];
    practices: SkillPractice[];
    members: HouseholdMember[];
};
