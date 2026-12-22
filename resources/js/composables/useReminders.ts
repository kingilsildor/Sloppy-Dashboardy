import { router } from '@inertiajs/vue3';
import type { ShallowRef } from 'vue';
import { shallowRef, watch } from 'vue';
import { usePolledJson } from '@/composables/usePolledJson';
import { destroy, index, snooze as postSnooze } from '@/routes/reminders';
import type { Reminder, ReminderResponse } from '@/types';

const REFRESH_DELAY = 15_000;

const reminders = shallowRef<Reminder[]>([]);
let refresh = () => Promise.resolve();

export type UseRemindersReturn = {
    reminders: Readonly<ShallowRef<Reminder[]>>;
    refresh: () => Promise<void>;
    dismiss: (reminder: Reminder) => void;
    snooze: (reminder: Reminder) => void;
};

export function useReminderPolling(): void {
    const { data, start } = usePolledJson<ReminderResponse[]>(
        index.url(),
        REFRESH_DELAY,
    );

    watch(data, (response) => {
        if (response) {
            reminders.value = response.map(({ dueInMs, ...reminder }) => ({
                ...reminder,
                dueAt: Date.now() + dueInMs,
            }));
        }
    });

    refresh = start;
    void start();
}

export function useReminders(): UseRemindersReturn {
    const visitOptions = {
        preserveScroll: true,
        preserveState: true,
        showProgress: false,
        onFinish: () => void refresh(),
    };

    return {
        reminders,
        refresh: () => refresh(),
        dismiss: (reminder) =>
            router.delete(destroy.url(reminder.id), visitOptions),
        snooze: (reminder) =>
            router.post(postSnooze.url(reminder.id), {}, visitOptions),
    };
}
