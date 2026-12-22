<script setup lang="ts">
import { computed, ref, useTemplateRef, watch } from 'vue';
import BaseDialog from '@/components/BaseDialog.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { news } from '@/routes/widgets';
import type { NewsItem, Widget } from '@/types';
import { newsSources } from '@/widgets/newsSources';

const ITEM_HEIGHT = 65;
const TWO_COLUMNS_WIDTH = 600;

const props = defineProps<{
    widget: Widget<'news'>;
}>();

const { data, hasFailed, start } = usePolledJson<NewsItem[]>(
    news.url(props.widget.id),
    5 * 60_000,
);

watch(
    () => props.widget.settings.sources,
    () => void start(),
    { immediate: true },
);

const dateLocale = useDateLocale();
const list = useTemplateRef('list');
const { width, height } = useElementSize(list);
const openItem = ref<NewsItem | null>(null);

const visibleItems = computed(
    () =>
        data.value?.slice(
            0,
            Math.floor(height.value / ITEM_HEIGHT) *
                (width.value >= TWO_COLUMNS_WIDTH ? 2 : 1),
        ) ?? [],
);

const getDetails = ({ source, publishedAt }: NewsItem) => {
    const moment = new Date(publishedAt).toLocaleString(dateLocale.value, {
        weekday: 'short',
        hour: '2-digit',
        minute: '2-digit',
    });

    return `${newsSources[source]} · ${moment}`;
};
</script>

<template>
    <div class="news-widget">
        <p v-if="hasFailed" class="news-widget__message">
            {{ $t('widgets.news.failed') }}
        </p>

        <p v-else-if="!data" class="news-widget__message">
            {{ $t('widgets.news.loading') }}
        </p>

        <ul v-else ref="list" class="news-widget__list">
            <li
                v-for="item in visibleItems"
                :key="item.link"
                class="news-widget__item"
            >
                <button
                    type="button"
                    class="news-widget__headline"
                    @click="openItem = item"
                >
                    <span class="news-widget__title">{{ item.title }}</span>
                    <span class="news-widget__details">
                        {{ getDetails(item) }}
                    </span>
                </button>
            </li>
        </ul>

        <BaseDialog
            v-if="openItem"
            :open="true"
            :title="openItem.title"
            :description="getDetails(openItem)"
            @update:open="openItem = null"
        >
            <p>{{ openItem.summary }}</p>
            <a
                :href="openItem.link"
                target="_blank"
                rel="noopener noreferrer"
                class="news-widget__link"
            >
                {{
                    $t('widgets.news.readMore', {
                        source: newsSources[openItem.source],
                    })
                }}
            </a>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.news-widget {
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        display: grid;
        place-items: center;
        height: 100%;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__list {
        display: grid;
        grid-auto-rows: 65px;
        grid-template-columns: minmax(0, 1fr);
        column-gap: 16px;
        height: 100%;
        margin: 0;
        padding: 0;
        list-style: none;

        @container widget (min-width: 600px) {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    &__item {
        min-width: 0;
    }

    &__headline {
        display: flex;
        flex-direction: column;
        justify-content: center;
        width: 100%;
        height: 65px;
        padding: 0 8px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        text-align: left;
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__title {
        display: -webkit-box;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        font-weight: 600;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        line-height: 1.3;
    }

    &__link {
        display: inline-flex;
        align-items: center;
        min-height: 45px;
        color: var(--color-accent);
        font-weight: 600;

        &:active {
            color: var(--color-accent-strong);
        }
    }
}
</style>
