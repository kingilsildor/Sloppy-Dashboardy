<script setup lang="ts">
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useNow } from '@/composables/useNow';
import type { Locale } from '@/i18n';
import { getBearQuote } from '@/widgets/bearQuotes';

const { locale } = useI18n();
const now = useNow();
const quote = computed(() => getBearQuote(now.value, locale.value as Locale));
</script>

<template>
    <figure class="quote-widget">
        <blockquote class="quote-widget__text">{{ quote }}</blockquote>
        <figcaption class="quote-widget__source">
            {{ $t('widgets.quote.source') }}
        </figcaption>
    </figure>
</template>

<style lang="scss">
.quote-widget {
    display: grid;
    align-content: center;
    gap: 8px;
    height: 100%;
    margin: 0;
    text-align: center;

    &__text {
        margin: 0;
        font-size: clamp(1rem, min(7cqw, 14cqh), 2.5rem);
        font-weight: 600;
        line-height: 1.3;
        text-wrap: balance;
    }

    &__source {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
