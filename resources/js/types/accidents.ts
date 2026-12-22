import type { Profile } from '@/types/profiles';

export type AccidentCounter = {
    profile: Profile;
    days: number | null;
    record: number | null;
};
