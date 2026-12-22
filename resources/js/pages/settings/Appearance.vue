<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import { useAppearance } from '@/composables/useAppearance';
import type { Locale } from '@/i18n';
import { locales, updateLocale } from '@/i18n';
import type { Appearance } from '@/types';

defineOptions({
    layout: {
        title: 'settings.appearance.title',
    },
});

const { t, locale } = useI18n();
const { appearance, updateAppearance } = useAppearance();

const selectedAppearance = computed({
    get: () => appearance.value,
    set: updateAppearance,
});

const selectedLocale = computed({
    get: () => locale.value as Locale,
    set: updateLocale,
});

const appearanceOptions = computed<{ value: Appearance; label: string }[]>(
    () => [
        { value: 'system', label: t('settings.appearance.system') },
        { value: 'light', label: t('settings.appearance.light') },
        { value: 'dark', label: t('settings.appearance.dark') },
    ],
);

const localeOptions = (Object.keys(locales) as Locale[]).map((value) => ({
    value,
    label: locales[value],
}));
</script>

<template>
    <ChoiceGroup
        v-model="selectedAppearance"
        name="appearance"
        :legend="$t('settings.appearance.theme')"
        :options="appearanceOptions"
    />
    <ChoiceGroup
        v-model="selectedLocale"
        name="locale"
        :legend="$t('settings.appearance.language')"
        :options="localeOptions"
    />
</template>
