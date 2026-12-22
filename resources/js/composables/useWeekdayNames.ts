import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';

const MONDAY = Date.UTC(2024, 0, 1);
const DAY = 86_400_000;

export const weekdays = [1, 2, 3, 4, 5, 6, 7];

export function useWeekdayNames(): ComputedRef<Record<number, string>> {
    const dateLocale = useDateLocale();

    return computed(() =>
        Object.fromEntries(
            weekdays.map((weekday) => [
                weekday,
                new Date(MONDAY + (weekday - 1) * DAY).toLocaleDateString(
                    dateLocale.value,
                    { weekday: 'short', timeZone: 'UTC' },
                ),
            ]),
        ),
    );
}
