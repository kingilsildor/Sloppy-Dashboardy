import type { Profile } from '@/types/profiles';

export type Calendar = {
    id: number;
    name: string;
    profile: Profile;
};

export type AgendaEvent = {
    title: string;
    location: string | null;
    calendars: string[];
    startsAt: string | null;
    endsAt: string | null;
};

export type AgendaDay = {
    date: string;
    daysFromToday: number;
    events: AgendaEvent[];
};

export type Agenda = {
    hasCalendars: boolean;
    unavailable: string[];
    days: AgendaDay[];
};
