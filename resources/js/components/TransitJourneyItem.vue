<script setup lang="ts">
import { computed } from 'vue';
import TransitBadge from '@/components/TransitBadge.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { TransitJourney } from '@/types';

const props = defineProps<{
    journey: TransitJourney;
}>();

const dateLocale = useDateLocale();

const formatTime = (moment: string) =>
    new Date(moment).toLocaleTimeString(dateLocale.value, {
        hour: '2-digit',
        minute: '2-digit',
    });

const minutes = computed(() =>
    Math.round(
        (new Date(props.journey.arrivesAt).getTime() -
            new Date(props.journey.departsAt).getTime()) /
            60_000,
    ),
);
</script>

<template>
    <div class="transit-journey-item">
        <div class="transit-journey-item__text">
            <p class="transit-journey-item__times">
                {{ formatTime(journey.departsAt) }} –
                {{ formatTime(journey.arrivesAt) }}
            </p>
            <p class="transit-journey-item__duration">
                {{ $t('widgets.transit.minutes', { minutes }) }}
            </p>
        </div>

        <div class="transit-journey-item__legs">
            <span v-if="journey.legs.length === 0">
                {{ $t('widgets.transit.walk') }}
            </span>
            <TransitBadge
                v-for="(leg, position) in journey.legs"
                :key="position"
                :mode="leg.mode"
                :line="leg.line"
            />
        </div>
    </div>
</template>

<style lang="scss">
.transit-journey-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    height: 50px;

    &__text {
        flex-shrink: 0;
        font-variant-numeric: tabular-nums;
        line-height: 1.3;
    }

    &__times {
        font-weight: 600;
    }

    &__duration {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__legs {
        display: flex;
        gap: 4px;
        min-width: 0;
        overflow: hidden;
    }
}
</style>
