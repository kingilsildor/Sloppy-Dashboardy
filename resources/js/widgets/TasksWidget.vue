<script setup lang="ts">
import { computed, ref, useTemplateRef, watch } from 'vue';
import TaskCompletionDialog from '@/components/TaskCompletionDialog.vue';
import TaskCompletionItem from '@/components/TaskCompletionItem.vue';
import TaskItem from '@/components/TaskItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index } from '@/routes/tasks';
import { tasks } from '@/routes/widgets';
import type { Task, TasksOfToday, Widget } from '@/types';

const ITEM_HEIGHT = 50;
const GAP = 4;
const TWO_COLUMNS_WIDTH = 600;

const props = defineProps<{
    widget: Widget<'tasks'>;
}>();

const { data, hasFailed, start } = usePolledJson<TasksOfToday>(
    tasks.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const list = useTemplateRef('list');
const { width, height } = useElementSize(list);

const capacity = computed(
    () =>
        Math.floor((height.value + GAP) / (ITEM_HEIGHT + GAP)) *
        (width.value >= TWO_COLUMNS_WIDTH ? 2 : 1),
);

const visibleTasks = computed(
    () => data.value?.tasks.slice(0, capacity.value) ?? [],
);

const visibleCompletions = computed(
    () =>
        data.value?.completions.slice(
            0,
            capacity.value - visibleTasks.value.length,
        ) ?? [],
);

const hiddenCount = computed(
    () => (data.value?.tasks.length ?? 0) - visibleTasks.value.length,
);

const completingTask = ref<Task | null>(null);
</script>

<template>
    <div class="tasks-widget">
        <WidgetHeader
            :href="index.url()"
            :title="
                data?.profile.name
                    ? $t('widgets.tasks.personalTitle', {
                          name: data.profile.name,
                      })
                    : $t('widgets.tasks.title')
            "
            :link-text="
                hiddenCount > 0
                    ? $t('widgets.tasks.more', hiddenCount)
                    : $t('widgets.tasks.all')
            "
        />

        <p v-if="hasFailed" class="tasks-widget__message">
            {{ $t('widgets.tasks.failed') }}
        </p>

        <p v-else-if="!data" class="tasks-widget__message">
            {{ $t('widgets.tasks.loading') }}
        </p>

        <template v-else>
            <p v-if="data.tasks.length === 0" class="tasks-widget__done">
                {{ $t('widgets.tasks.done') }}
            </p>

            <ul ref="list" class="tasks-widget__list">
                <li
                    v-for="task in visibleTasks"
                    :key="`task-${task.id}`"
                    class="tasks-widget__item"
                >
                    <TaskItem :task="task" @complete="completingTask = task" />
                </li>
                <li
                    v-for="completion in visibleCompletions"
                    :key="`completion-${completion.id}`"
                    class="tasks-widget__item"
                >
                    <TaskCompletionItem
                        :completion="completion"
                        @undone="start"
                    />
                </li>
            </ul>
        </template>

        <TaskCompletionDialog
            v-if="completingTask && data"
            :task="completingTask"
            :members="data.members"
            @close="completingTask = null"
            @completed="start"
        />
    </div>
</template>

<style lang="scss">
.tasks-widget {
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

    &__done {
        padding: 8px;
        color: var(--color-text-muted);
    }

    &__list {
        display: grid;
        flex-grow: 1;
        grid-auto-rows: 50px;
        grid-template-columns: minmax(0, 1fr);
        gap: 4px 16px;
        min-height: 0;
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
}
</style>
