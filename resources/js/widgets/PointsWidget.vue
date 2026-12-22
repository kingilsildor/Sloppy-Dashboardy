<script setup lang="ts">
import { computed, useTemplateRef } from 'vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index, list as listPoints } from '@/routes/points';
import type { PointsResponse } from '@/types';

const ITEM_HEIGHT = 40;

const { data, hasFailed, start } = usePolledJson<PointsResponse>(
    listPoints.url(),
    60_000,
);

void start();

const list = useTemplateRef('list');
const { height } = useElementSize(list);

const ownScore = computed(() =>
    data.value?.scores.find(({ id }) => id === data.value?.profile.id),
);
const visibleScores = computed(
    () =>
        data.value?.scores.slice(0, Math.floor(height.value / ITEM_HEIGHT)) ??
        [],
);
</script>

<template>
    <div class="points-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.points.title')"
            :link-text="$t('widgets.points.all')"
        />

        <p v-if="hasFailed" class="points-widget__message">
            {{ $t('widgets.points.failed') }}
        </p>

        <p v-else-if="!data" class="points-widget__message">
            {{ $t('widgets.points.loading') }}
        </p>

        <p v-else-if="ownScore" class="points-widget__own">
            <strong class="points-widget__number">{{ ownScore.week }}</strong>
            {{ $t('points.thisWeek') }} ·
            {{ $t('points.inTotal', { points: ownScore.total }) }}
        </p>

        <ol v-else ref="list" class="points-widget__list">
            <li
                v-for="score in visibleScores"
                :key="score.id"
                class="points-widget__item"
            >
                <span class="points-widget__name">{{ score.name }}</span>
                <strong class="points-widget__points">{{ score.week }}</strong>
            </li>
        </ol>
    </div>
</template>

<style lang="scss">
.points-widget {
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

    &__own {
        margin: auto;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        text-align: center;
    }

    &__number {
        display: block;
        color: var(--color-accent);
        font-size: clamp(2rem, 30cqh, 6rem);
        font-variant-numeric: tabular-nums;
        line-height: 1.1;
    }

    &__list {
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0 8px;
        list-style: none;
    }

    &__item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        height: 40px;
    }

    &__name {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__points {
        color: var(--color-accent);
        font-size: var(--text-lg);
        font-variant-numeric: tabular-nums;
    }
}
</style>
