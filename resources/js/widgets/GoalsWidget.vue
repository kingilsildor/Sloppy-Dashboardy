<script setup lang="ts">
import { computed, useTemplateRef, watch } from 'vue';
import GoalItem from '@/components/GoalItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index } from '@/routes/goals';
import { goals } from '@/routes/widgets';
import type { GoalOverview, Widget } from '@/types';

const ITEM_HEIGHT = 65;

const props = defineProps<{
    widget: Widget<'goals'>;
}>();

const { data, hasFailed, start } = usePolledJson<GoalOverview>(
    goals.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const list = useTemplateRef('list');
const { height } = useElementSize(list);

const visibleGoals = computed(
    () =>
        data.value?.goals.slice(0, Math.floor(height.value / ITEM_HEIGHT)) ??
        [],
);
const reachedCount = computed(
    () =>
        data.value?.achievements.filter(({ reachedAt }) => reachedAt).length ??
        0,
);
</script>

<template>
    <div class="goals-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.goals.title')"
            :link-text="
                data
                    ? $t('widgets.goals.achievements', {
                          reached: reachedCount,
                          total: data.achievements.length,
                      })
                    : $t('widgets.goals.all')
            "
        />

        <p v-if="hasFailed" class="goals-widget__message">
            {{ $t('widgets.goals.failed') }}
        </p>

        <p v-else-if="!data" class="goals-widget__message">
            {{ $t('widgets.goals.loading') }}
        </p>

        <p v-else-if="data.goals.length === 0" class="goals-widget__message">
            {{ $t('goals.empty') }}
        </p>

        <ul v-else ref="list" class="goals-widget__list">
            <li v-for="goal in visibleGoals" :key="goal.id">
                <GoalItem :goal="goal" @changed="start" />
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
.goals-widget {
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
        padding: 0 8px 0 0;
        list-style: none;
    }
}
</style>
