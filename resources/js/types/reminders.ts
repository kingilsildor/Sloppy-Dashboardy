export type ReminderType = 'timer' | 'alarm';

export type ReminderResponse = {
    id: number;
    type: ReminderType;
    title: string | null;
    rings: boolean;
    snoozeMinutes: number | null;
    dueInMs: number;
};

export type Reminder = Omit<ReminderResponse, 'dueInMs'> & {
    dueAt: number;
};
