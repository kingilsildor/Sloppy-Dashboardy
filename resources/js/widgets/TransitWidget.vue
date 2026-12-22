<script setup lang="ts">
import { computed, useTemplateRef, watch } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import TransitJourneyItem from '@/components/TransitJourneyItem.vue';
import TransitLineItem from '@/components/TransitLineItem.vue';
import { useElementSize } from '@/composables/useElementSize';
import { useNow } from '@/composables/useNow';
import { usePolledJson } from '@/composables/usePolledJson';
import { transit } from '@/routes/widgets';
import type { TransitOverview, Widget } from '@/types';

const ITEM_HEIGHT = 50;

const props = defineProps<{
    widget: Widget<'transit'>;
}>();

const emit = defineEmits<{
    configure: [];
}>();

const { data, hasFailed, start } = usePolledJson<TransitOverview>(
    transit.url(props.widget.id),
    60_000,
);

watch(
    () => JSON.stringify(props.widget.settings),
    () => {
        if (props.widget.settings.place) {
            void start();
        }
    },
    { immediate: true },
);

const now = useNow();
const lineList = useTemplateRef('lineList');
const journeyList = useTemplateRef('journeyList');
const { height: lineListHeight } = useElementSize(lineList);
const { height: journeyListHeight } = useElementSize(journeyList);

const isUpcoming = (moment: string) =>
    new Date(moment).getTime() > now.value.getTime() - 30_000;

const lines = computed(() =>
    (data.value?.lines ?? [])
        .map((line) => ({
            ...line,
            departures: line.departures.filter(({ at }) => isUpcoming(at)),
        }))
        .filter(({ departures }) => departures.length > 0),
);
const visibleLines = computed(() =>
    lines.value.slice(0, Math.floor(lineListHeight.value / ITEM_HEIGHT)),
);
const visibleJourneys = computed(() =>
    (data.value?.journeys ?? [])
        .filter(({ departsAt }) => isUpcoming(departsAt))
        .slice(0, Math.floor(journeyListHeight.value / ITEM_HEIGHT)),
);
</script>

<template>
    <div v-if="!widget.settings.place" class="transit-widget__message">
        <p>{{ $t('widgets.transit.noPlace') }}</p>
        <BaseButton variant="secondary" @click="emit('configure')">
            {{ $t('widgets.transit.choosePlace') }}
        </BaseButton>
    </div>

    <p v-else-if="hasFailed" class="transit-widget__message">
        {{ $t('widgets.transit.failed') }}
    </p>

    <p v-else-if="!data" class="transit-widget__message">
        {{ $t('widgets.transit.loading') }}
    </p>

    <div
        v-else
        class="transit-widget"
        :class="{ 'transit-widget--with-route': widget.settings.destination }"
    >
        <section class="transit-widget__section">
            <div class="transit-widget__header">
                <h2 class="transit-widget__title">
                    {{ widget.settings.place.name }}
                </h2>
                <a
                    href="https://transitous.org/sources/"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="transit-widget__source"
                >
                    Transitous
                </a>
            </div>
            <p v-if="lines.length === 0" class="transit-widget__empty">
                {{ $t('widgets.transit.empty') }}
            </p>
            <ul v-else ref="lineList" class="transit-widget__list">
                <li
                    v-for="line in visibleLines"
                    :key="`${line.mode}-${line.line}-${line.headsign}`"
                >
                    <TransitLineItem :line="line" :now="now" />
                </li>
            </ul>
        </section>

        <section
            v-if="widget.settings.destination"
            class="transit-widget__section transit-widget__section--route"
        >
            <div class="transit-widget__header">
                <h2 class="transit-widget__title">
                    {{
                        $t('widgets.transit.to', {
                            place: widget.settings.destination.name,
                        })
                    }}
                </h2>
            </div>
            <p v-if="!data.journeys?.length" class="transit-widget__empty">
                {{
                    data.journeys
                        ? $t('widgets.transit.noJourneys')
                        : $t('widgets.transit.journeysFailed')
                }}
            </p>
            <ul v-else ref="journeyList" class="transit-widget__list">
                <li
                    v-for="journey in visibleJourneys"
                    :key="`${journey.departsAt}-${journey.arrivesAt}`"
                >
                    <TransitJourneyItem :journey="journey" />
                </li>
            </ul>
        </section>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.transit-widget {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    grid-template-rows: minmax(0, 1fr);
    gap: 4px 24px;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &--with-route {
        grid-template-rows: minmax(0, 1fr) 95px;

        @container widget (min-width: 600px) {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            grid-template-rows: minmax(0, 1fr);
        }
    }

    &__message {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        height: 100%;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__section {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 0;
    }

    &__header {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        height: 45px;
    }

    &__title {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__source {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        height: 45px;
        color: var(--color-text-muted);
        font-size: var(--text-sm);

        @include mixins.focus-ring;

        &:active {
            color: var(--color-accent);
        }
    }

    &__empty {
        color: var(--color-text-muted);
    }

    &__list {
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0;
        overflow: hidden;
        list-style: none;
    }
}
</style>
