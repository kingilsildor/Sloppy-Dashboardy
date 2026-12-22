<script setup lang="ts">
import { Clapperboard, Sparkles, Tv } from '@lucide/vue';
import type { Component } from 'vue';
import { computed, useTemplateRef, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import ExampleBadge from '@/components/ExampleBadge.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { plex } from '@/routes/widgets';
import type { MediaKind, PlexItem, PlexOverview, Widget } from '@/types';

const ITEM_HEIGHT = 50;
const TWO_COLUMNS_WIDTH = 600;

const kindIcons: Record<MediaKind, Component> = {
    movie: Clapperboard,
    series: Tv,
    anime: Sparkles,
};

const props = defineProps<{
    widget: Widget<'plex'>;
}>();

const { data, hasFailed, start } = usePolledJson<PlexOverview>(
    plex.url(props.widget.id),
    15 * 60_000,
);

watch(
    () => props.widget.settings.kinds,
    () => void start(),
    { immediate: true },
);

const { t } = useI18n();
const dateLocale = useDateLocale();
const list = useTemplateRef('list');
const { width, height } = useElementSize(list);

const visibleItems = computed(
    () =>
        data.value?.items.slice(
            0,
            Math.floor(height.value / ITEM_HEIGHT) *
                (width.value >= TWO_COLUMNS_WIDTH ? 2 : 1),
        ) ?? [],
);

const getDetails = ({ kind, year, season, episode }: PlexItem) =>
    [
        t(`widgets.plex.kind.${kind}`),
        season === null ? year : t('widgets.plex.episode', { season, episode }),
    ].join(' · ');

const formatDate = (date: string) =>
    new Date(`${date}T12:00`).toLocaleDateString(dateLocale.value, {
        day: 'numeric',
        month: 'short',
    });
</script>

<template>
    <div class="plex-widget">
        <div class="plex-widget__header">
            <h2 class="plex-widget__title">{{ $t('widgets.plex.heading') }}</h2>
            <ExampleBadge v-if="data?.isExample" />
        </div>

        <p v-if="hasFailed" class="plex-widget__message">
            {{ $t('widgets.plex.failed') }}
        </p>

        <p v-else-if="!data" class="plex-widget__message">
            {{ $t('widgets.plex.loading') }}
        </p>

        <ul v-else ref="list" class="plex-widget__list">
            <li
                v-for="item in visibleItems"
                :key="item.id"
                class="plex-widget__item"
            >
                <component
                    :is="kindIcons[item.kind]"
                    :size="25"
                    class="plex-widget__icon"
                    aria-hidden="true"
                />
                <div class="plex-widget__text">
                    <p class="plex-widget__name">{{ item.title }}</p>
                    <p class="plex-widget__details">{{ getDetails(item) }}</p>
                </div>
                <span class="plex-widget__date">
                    {{ formatDate(item.addedOn) }}
                </span>
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.plex-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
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
        column-gap: 24px;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;

        @container widget (min-width: 600px) {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    &__item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    &__icon {
        flex-shrink: 0;
        color: var(--color-accent);
    }

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__name,
    &__details {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__name {
        font-weight: 600;
    }

    &__details,
    &__date {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__date {
        flex-shrink: 0;
    }
}
</style>
