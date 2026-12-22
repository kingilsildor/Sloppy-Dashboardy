<script setup lang="ts">
import { useI18n } from 'vue-i18n';
import TransitBadge from '@/components/TransitBadge.vue';
import type { TransitDeparture, TransitLine } from '@/types';

const props = defineProps<{
    line: TransitLine;
    now: Date;
}>();

const { t } = useI18n();

const getMoment = ({ at }: TransitDeparture) => {
    const minutes = Math.floor(
        (new Date(at).getTime() - props.now.getTime()) / 60_000,
    );

    return minutes <= 0
        ? t('widgets.transit.now')
        : t('widgets.transit.minutes', { minutes });
};
</script>

<template>
    <div class="transit-line-item">
        <TransitBadge :mode="line.mode" :line="line.line" />

        <div class="transit-line-item__text">
            <p class="transit-line-item__headsign">{{ line.headsign }}</p>
            <p class="transit-line-item__stop">{{ line.stop }}</p>
        </div>

        <ul class="transit-line-item__departures">
            <li
                v-for="departure in line.departures.slice(0, 2)"
                :key="departure.at"
                class="transit-line-item__departure"
                :class="{ 'is-cancelled': departure.isCancelled }"
            >
                <span class="transit-line-item__moment">
                    {{ getMoment(departure) }}
                </span>
                <span
                    v-if="departure.isCancelled"
                    class="transit-line-item__notice"
                >
                    {{ $t('widgets.transit.cancelled') }}
                </span>
                <span
                    v-else-if="departure.delayMinutes > 0"
                    class="transit-line-item__notice"
                >
                    {{
                        $t('widgets.transit.delay', {
                            minutes: departure.delayMinutes,
                        })
                    }}
                </span>
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.transit-line-item {
    display: flex;
    align-items: center;
    gap: 12px;
    height: 50px;

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__headsign,
    &__stop {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__headsign {
        font-weight: 600;
    }

    &__stop {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__departures {
        flex-shrink: 0;
        margin: 0;
        padding: 0;
        font-variant-numeric: tabular-nums;
        line-height: 1.3;
        list-style: none;
        text-align: right;
    }

    &__departure {
        &:first-child {
            font-weight: 600;
        }

        &:not(:first-child) {
            color: var(--color-text-muted);
            font-size: var(--text-sm);
        }
    }

    &__moment {
        .is-cancelled & {
            text-decoration: line-through;
        }
    }

    &__notice {
        color: var(--color-danger);
        font-size: var(--text-sm);
    }
}
</style>
