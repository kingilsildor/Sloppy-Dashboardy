<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import PlantItem from '@/components/PlantItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index, list as listPlants } from '@/routes/plants';
import type { Plant } from '@/types';

const ITEM_HEIGHT = 50;

const { data, hasFailed, start } = usePolledJson<Plant[]>(
    listPlants.url(),
    60_000,
);

void start();

const list = useTemplateRef('list');
const { height } = useElementSize(list);

const visiblePlants = computed(
    () => data.value?.slice(0, Math.floor(height.value / ITEM_HEIGHT)) ?? [],
);
const hiddenDueCount = computed(
    () =>
        data.value
            ?.slice(visiblePlants.value.length)
            .filter(({ daysUntilDue }) => daysUntilDue <= 0).length ?? 0,
);
</script>

<template>
    <div class="plants-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.plants.title')"
            :link-text="
                hiddenDueCount > 0
                    ? $t('widgets.plants.more', hiddenDueCount)
                    : $t('widgets.plants.all')
            "
        />

        <p v-if="hasFailed" class="plants-widget__message">
            {{ $t('widgets.plants.failed') }}
        </p>

        <p v-else-if="!data" class="plants-widget__message">
            {{ $t('widgets.plants.loading') }}
        </p>

        <p v-else-if="data.length === 0" class="plants-widget__message">
            {{ $t('plants.empty') }}
        </p>

        <ul v-else ref="list" class="plants-widget__list">
            <li v-for="plant in visiblePlants" :key="plant.id">
                <PlantItem :plant="plant" @watered="start" />
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.plants-widget {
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
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }
}
</style>
