import type { ComputedRef } from 'vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

export function useDateLocale(): ComputedRef<string> {
    const { locale } = useI18n();

    return computed(() => (locale.value === 'en' ? 'en-GB' : 'nl-NL'));
}
