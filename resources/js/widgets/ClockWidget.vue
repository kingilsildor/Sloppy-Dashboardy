<script setup lang="ts">
import { computed, onUnmounted, ref } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { Widget } from '@/types';

const props = defineProps<{
    widget: Widget<'clock'>;
}>();

const dateLocale = useDateLocale();
const now = ref(new Date());
let timer: ReturnType<typeof setTimeout>;

const tick = () => {
    now.value = new Date();
    timer = setTimeout(tick, 1000 - now.value.getMilliseconds());
};

tick();
onUnmounted(() => clearTimeout(timer));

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
    </div>
</template>

<style lang="scss">
.clock-widget {
    display: grid;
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
}
</style>
