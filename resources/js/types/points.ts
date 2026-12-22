import type { Profile } from '@/types/profiles';

export type Score = {
    id: number;
    name: string;
    week: number;
    month: number;
    total: number;
};

export type PointsResponse = {
    profile: Profile;
    scores: Score[];
};
