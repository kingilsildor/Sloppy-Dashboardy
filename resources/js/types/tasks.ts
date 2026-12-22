import type { Profile } from '@/types/profiles';
import type { Room } from '@/types/rooms';

export type HouseholdMember = {
    id: number;
    name: string;
};

export type TaskRecurrence = 'daily' | 'weekly' | 'interval';

export type TaskAssignment = 'person' | 'rotation' | 'anyone';

export type TaskWeight = 'light' | 'normal' | 'heavy';

export type Task = {
    id: number;
    title: string;
    recurrence: TaskRecurrence;
    intervalDays: number | null;
    dueOn: string;
    daysUntilDue: number;
    isDoneForToday: boolean;
    assignment: TaskAssignment;
    weight: TaskWeight;
    room: Pick<Room, 'id' | 'name'> | null;
    assignee: HouseholdMember | null;
};

export type TaskCompletion = {
    id: number;
    title: string;
    performer: string;
    completedAt: string;
    canBeUndone: boolean;
};

export type TasksOfToday = {
    profile: Profile;
    tasks: Task[];
    completions: TaskCompletion[];
    members: HouseholdMember[];
};
