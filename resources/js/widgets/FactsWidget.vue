<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import { useElementSize } from '@/composables/useElementSize';
import { useNow } from '@/composables/useNow';
import type { Locale } from '@/i18n';
import { getFactsOfTheDay } from '@/widgets/facts';

const HEIGHT_FOR_ALL_FACTS = 180;

const { locale } = useI18n();
const now = useNow();
const widget = useTemplateRef('widget');
const { height } = useElementSize(widget);

const facts = computed(() => {
    const factsOfTheDay = getFactsOfTheDay(now.value, locale.value as Locale);

    return height.value >= HEIGHT_FOR_ALL_FACTS
        ? factsOfTheDay
        : factsOfTheDay.slice(0, 1);
});
</script>

<template>
    <div ref="widget" class="facts-widget">
        <h2 class="facts-widget__title">{{ $t('widgets.facts.intro') }}</h2>
        <ul class="facts-widget__list">
            <li v-for="fact in facts" :key="fact" class="facts-widget__fact">
                {{ fact }}
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.facts-widget {
    display: flex;
    flex-direction: column;
    gap: 8px;
    height: 100%;

    &__title {
        color: var(--color-accent);
        font-size: var(--text-sm);
    }

    &__list {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        gap: 12px;
        justify-content: center;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__fact {
        font-size: clamp(1rem, min(5cqw, 8cqh), 1.75rem);
        font-weight: 600;
        line-height: 1.3;
        text-wrap: balance;
    }
}
</style>
