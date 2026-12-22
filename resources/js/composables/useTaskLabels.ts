import { useI18n } from 'vue-i18n';
import { useDateLocale } from '@/composables/useDateLocale';
import type { Task } from '@/types';

type Due = Pick<Task, 'dueOn' | 'daysUntilDue'>;

export type UseTaskLabelsReturn = {
    getDueLabel: (due: Due) => string;
    getRecurrenceLabel: (task: Task) => string;
    getAssigneeLabel: (task: Task) => string;
};

export function useTaskLabels(): UseTaskLabelsReturn {
    const { t } = useI18n();
    const dateLocale = useDateLocale();

    const formatDueOn = (
        task: Pick<Due, 'dueOn'>,
        options: Intl.DateTimeFormatOptions,
    ) =>
        new Date(`${task.dueOn}T12:00`).toLocaleDateString(
            dateLocale.value,
            options,
        );

    const getDueLabel = (task: Due) => {
        if (task.daysUntilDue < 0) {
            return t('tasks.due.late', -task.daysUntilDue);
        }

        if (task.daysUntilDue === 0) {
            return t('tasks.due.today');
        }

        if (task.daysUntilDue === 1) {
            return t('tasks.due.tomorrow');
        }

        return formatDueOn(task, {
            weekday: 'short',
            day: 'numeric',
            month: 'short',
        });
    };

    const getRecurrenceLabel = (task: Task) =>
        t(`tasks.recurrenceLabel.${task.recurrence}`, {
            weekday: formatDueOn(task, { weekday: 'long' }),
            days: task.intervalDays,
        });

    const getAssigneeLabel = (task: Task) => {
        if (!task.assignee) {
            return t('tasks.assigneeLabel.anyone');
        }

        return task.assignment === 'rotation'
            ? t('tasks.assigneeLabel.rotation', { name: task.assignee.name })
            : task.assignee.name;
    };

    return { getDueLabel, getRecurrenceLabel, getAssigneeLabel };
}
