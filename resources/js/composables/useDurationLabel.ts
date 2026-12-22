import { useI18n } from 'vue-i18n';

export function useDurationLabel(): (totalMinutes: number) => string {
    const { t } = useI18n();

    return (totalMinutes) => {
        const hours = Math.floor(totalMinutes / 60);
        const minutes = totalMinutes % 60;

        if (hours === 0) {
            return t('skills.minutes', { minutes });
        }

        return minutes === 0
            ? t('skills.hours', { hours })
            : t('skills.hoursAndMinutes', { hours, minutes });
    };
}
