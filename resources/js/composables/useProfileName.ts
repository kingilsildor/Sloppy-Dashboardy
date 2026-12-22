import { useI18n } from 'vue-i18n';
import type { Profile } from '@/types';

export function useProfileName(): (profile: Profile) => string {
    const { t } = useI18n();

    return (profile) => profile.name ?? t('profiles.household');
}
