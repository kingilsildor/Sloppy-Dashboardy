<script setup lang="ts">
import { computed } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { useNow } from '@/composables/useNow';
import type { Widget } from '@/types';
import { getSponsor } from '@/widgets/sponsors';

const props = defineProps<{
    widget: Widget<'clock'>;
}>();

const dateLocale = useDateLocale();
const now = useNow();

const time = computed(() =>
    now.value.toLocaleTimeString(dateLocale.value, {
        hour: '2-digit',
        minute: '2-digit',
        second: props.widget.settings.showSeconds ? '2-digit' : undefined,
        hourCycle: 'h23',
    }),
);

const date = computed(() =>
    now.value.toLocaleDateString(dateLocale.value, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
    }),
);
</script>

<template>
    <div class="clock-widget">
        <time
            class="clock-widget__time"
            :class="{
                'clock-widget__time--with-seconds': widget.settings.showSeconds,
            }"
        >
            {{ time }}
        </time>
        <p class="clock-widget__date">{{ date }}</p>
        <p class="clock-widget__sponsor">
            {{ $t('widgets.clock.sponsor', { sponsor: getSponsor(now) }) }}
        </p>
    </div>
</template>

<style lang="scss">
.clock-widget {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-content: center;
    justify-items: center;
    height: 100%;
    text-align: center;

    &__time {
        font-size: clamp(2rem, min(28cqw, 50cqh), 12rem);
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        line-height: 1.1;

        &--with-seconds {
            font-size: clamp(1.5rem, min(18cqw, 50cqh), 12rem);
        }
    }

    &__date {
        color: var(--color-text-muted);
        font-size: clamp(0.875rem, min(5cqw, 12cqh), 2rem);

        &::first-letter {
            text-transform: uppercase;
        }
    }

    &__sponsor {
        display: none;
        margin-top: 8px;
        overflow: hidden;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        text-overflow: ellipsis;
        white-space: nowrap;

        @container widget (min-height: 140px) {
            display: block;
        }
    }
}
</style>
