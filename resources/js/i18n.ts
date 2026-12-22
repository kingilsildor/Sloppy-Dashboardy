import { createI18n } from 'vue-i18n';
import en from '@/locales/en';
import nl from '@/locales/nl';

export const locales = { nl: 'Nederlands', en: 'English' };

export type Locale = keyof typeof locales;

export const i18n = createI18n({
    legacy: false,
    locale: document.documentElement.lang as Locale,
    fallbackLocale: 'en',
    messages: { nl, en },
});

export function updateLocale(locale: Locale): void {
    i18n.global.locale.value = locale;
    document.documentElement.lang = locale;
    document.cookie = `locale=${locale};path=/;max-age=31536000;SameSite=Lax`;
}
