import { useI18n } from 'vue-i18n';
import { useDateLocale } from '@/composables/useDateLocale';
import type { AgendaDay, AgendaEvent } from '@/types';

type Day = Pick<AgendaDay, 'date' | 'daysFromToday'>;

export type UseAgendaLabelsReturn = {
    getDayLabel: (day: Day) => string;
    getTimeLabel: (event: AgendaEvent) => string;
};

export function useAgendaLabels(): UseAgendaLabelsReturn {
    const { t } = useI18n();
    const dateLocale = useDateLocale();

    const getDayLabel = ({ date, daysFromToday }: Day) => {
        if (daysFromToday < 2) {
            return t(daysFromToday === 0 ? 'agenda.today' : 'agenda.tomorrow');
        }

        return new Date(`${date}T12:00`).toLocaleDateString(dateLocale.value, {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
        });
    };

    const getTimeLabel = ({ startsAt, endsAt }: AgendaEvent) => {
        if (startsAt && endsAt) {
            return startsAt === endsAt ? startsAt : `${startsAt} – ${endsAt}`;
        }

        if (startsAt) {
            return t('agenda.from', { time: startsAt });
        }

        return endsAt
            ? t('agenda.until', { time: endsAt })
            : t('agenda.allDay');
    };

    return { getDayLabel, getTimeLabel };
}
