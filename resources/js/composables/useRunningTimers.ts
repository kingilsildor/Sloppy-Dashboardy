import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { useNow } from '@/composables/useNow';
import { useReminders } from '@/composables/useReminders';
import type { Reminder } from '@/types';

export type RunningTimer = {
    reminder: Reminder;
    remaining: string;
};

const twoDigits = (value: number) => String(value).padStart(2, '0');

const formatRemaining = (milliseconds: number) => {
    const total = Math.ceil(milliseconds / 1000);
    const hours = Math.floor(total / 3600);
    const minutes = Math.floor((total % 3600) / 60);
    const seconds = twoDigits(total % 60);

    return hours > 0
        ? `${hours}:${twoDigits(minutes)}:${seconds}`
        : `${minutes}:${seconds}`;
};

export function useRunningTimers(): ComputedRef<RunningTimer[]> {
    const { reminders } = useReminders();
    const now = useNow();

    return computed(() =>
        reminders.value
            .filter(
                ({ type, dueAt }) =>
                    type === 'timer' && dueAt > now.value.getTime(),
            )
            .map((reminder) => ({
                reminder,
                remaining: formatRemaining(
                    reminder.dueAt - now.value.getTime(),
                ),
            })),
    );
}
