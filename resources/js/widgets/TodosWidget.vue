<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { computed, ref, useTemplateRef, watch } from 'vue';
import BaseDialog from '@/components/BaseDialog.vue';
import TodoForm from '@/components/TodoForm.vue';
import TodoItem from '@/components/TodoItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { useProfileName } from '@/composables/useProfileName';
import { index } from '@/routes/todos';
import { todos } from '@/routes/widgets';
import type { TodoList, Widget } from '@/types';

const ITEM_HEIGHT = 50;
const GAP = 4;
const TWO_COLUMNS_WIDTH = 600;

const props = defineProps<{
    widget: Widget<'todos'>;
}>();

const { data, hasFailed, start } = usePolledJson<TodoList>(
    todos.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const getProfileName = useProfileName();
const list = useTemplateRef('list');
const { width, height } = useElementSize(list);
const isAdding = ref(false);

const visibleTodos = computed(
    () =>
        data.value?.todos.slice(
            0,
            Math.floor((height.value + GAP) / (ITEM_HEIGHT + GAP)) *
                (width.value >= TWO_COLUMNS_WIDTH ? 2 : 1),
        ) ?? [],
);

const hiddenCount = computed(
    () =>
        data.value?.todos
            .slice(visibleTodos.value.length)
            .filter(({ isDone }) => !isDone).length ?? 0,
);
</script>

<template>
    <div class="todos-widget">
        <WidgetHeader
            :href="index.url()"
            :title="
                data ? getProfileName(data.profile) : $t('widgets.todos.title')
            "
            :link-text="
                hiddenCount > 0
                    ? $t('widgets.todos.more', hiddenCount)
                    : $t('widgets.todos.all')
            "
        >
            <button
                v-if="data"
                type="button"
                class="todos-widget__add"
                :aria-label="$t('todos.new')"
                @click="isAdding = true"
            >
                <Plus :size="20" />
            </button>
        </WidgetHeader>

        <p v-if="hasFailed" class="todos-widget__message">
            {{ $t('widgets.todos.failed') }}
        </p>

        <p v-else-if="!data" class="todos-widget__message">
            {{ $t('widgets.todos.loading') }}
        </p>

        <p v-else-if="data.todos.length === 0" class="todos-widget__message">
            {{ $t('todos.empty') }}
        </p>

        <ul v-else ref="list" class="todos-widget__list">
            <li
                v-for="todo in visibleTodos"
                :key="todo.id"
                class="todos-widget__item"
            >
                <TodoItem :todo="todo" @changed="start" />
            </li>
        </ul>

        <BaseDialog
            v-if="data"
            v-model:open="isAdding"
            :title="getProfileName(data.profile)"
        >
            <TodoForm :profile="data.profile" focus @saved="start" />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.todos-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__add {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 45px;
        height: 45px;
        padding: 0;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-accent);
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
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
