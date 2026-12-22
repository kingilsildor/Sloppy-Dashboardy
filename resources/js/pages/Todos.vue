<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { Trash2 } from '@lucide/vue';
import TodoForm from '@/components/TodoForm.vue';
import TodoItem from '@/components/TodoItem.vue';
import { useProfileName } from '@/composables/useProfileName';
import { destroy } from '@/routes/todos';
import type { Todo, TodoList } from '@/types';

defineProps<{
    lists: TodoList[];
}>();

const getProfileName = useProfileName();

usePoll(60_000);

const removeTodo = (todo: Todo) =>
    router.delete(destroy.url(todo.id), {
        preserveScroll: true,
        preserveState: true,
    });
</script>

<template>
    <Head :title="$t('todos.title')" />

    <h1 class="visually-hidden">{{ $t('todos.title') }}</h1>

    <div class="todos-page">
        <section
            v-for="{ profile, todos } in lists"
            :key="profile.id ?? 'household'"
            class="todos-page__panel"
        >
            <h2 class="todos-page__title">{{ getProfileName(profile) }}</h2>

            <TodoForm :profile="profile" />

            <p v-if="todos.length === 0" class="todos-page__empty">
                {{ $t('todos.empty') }}
            </p>

            <ul v-else class="todos-page__list">
                <li
                    v-for="todo in todos"
                    :key="todo.id"
                    class="todos-page__row"
                >
                    <TodoItem :todo="todo" with-full-title />
                    <button
                        type="button"
                        class="todos-page__remove"
                        :aria-label="$t('todos.remove', { todo: todo.title })"
                        @click="removeTodo(todo)"
                    >
                        <Trash2 :size="20" />
                    </button>
                </li>
            </ul>
        </section>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.todos-page {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr));
    align-items: start;
    gap: 16px;

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        min-width: 0;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);
    }

    &__title {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__empty {
        color: var(--color-text-muted);
    }

    &__list {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 4px;
        min-width: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__row {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    &__remove {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 45px;
        height: 45px;
        padding: 0;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-text-muted);
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
    }
}
</style>
