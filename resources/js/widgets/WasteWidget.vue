<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import WasteItem from '@/components/WasteItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { collections, index } from '@/routes/waste';
import type { WasteCalendar } from '@/types';

const ITEM_HEIGHT = 50;
const TWO_COLUMNS_WIDTH = 600;

const { data, hasFailed, start } = usePolledJson<WasteCalendar>(
    collections.url(),
    60_000,
);

void start();

const list = useTemplateRef('list');
const { width, height } = useElementSize(list);

const visibleDays = computed(
    () =>
        data.value?.days.slice(
            0,
            Math.floor(height.value / ITEM_HEIGHT) *
                (width.value >= TWO_COLUMNS_WIDTH ? 2 : 1),
        ) ?? [],
);
</script>

<template>
    <div class="waste-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.waste.title')"
            :link-text="$t('widgets.waste.all')"
        />

        <p
            v-if="hasFailed || data?.isUnavailable"
            class="waste-widget__message"
        >
            {{ $t('waste.failed') }}
        </p>

        <p v-else-if="!data" class="waste-widget__message">
            {{ $t('waste.loading') }}
        </p>

        <p v-else-if="!data.hasAddress" class="waste-widget__message">
            {{ $t('waste.noAddress') }}
        </p>

        <ul v-else ref="list" class="waste-widget__list">
            <li
                v-for="day in visibleDays"
                :key="day.date"
                class="waste-widget__item"
            >
                <WasteItem :day="day" />
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.waste-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        margin: auto;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__list {
        display: grid;
        flex-grow: 1;
        grid-auto-rows: 50px;
        grid-template-columns: minmax(0, 1fr);
        column-gap: 16px;
        min-height: 0;
        margin: 0;
        padding: 0 8px;
        list-style: none;

        @container widget (min-width: 600px) {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    &__item {
        min-width: 0;
    }
}
</style>
