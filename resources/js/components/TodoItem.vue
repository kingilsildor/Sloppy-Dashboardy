<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Check } from '@lucide/vue';
import { ref } from 'vue';
import { update } from '@/routes/todos';
import type { Todo } from '@/types';

const props = defineProps<{
    todo: Todo;
    withFullTitle?: boolean;
}>();

const emit = defineEmits<{
    changed: [];
}>();

const isSaving = ref(false);

const toggle = () =>
    router.patch(
        update.url(props.todo.id),
        { is_done: !props.todo.isDone },
        {
            preserveScroll: true,
            preserveState: true,
            showProgress: false,
            onStart: () => (isSaving.value = true),
            onSuccess: () => emit('changed'),
            onFinish: () => (isSaving.value = false),
        },
    );
</script>

<template>
    <button
        type="button"
        class="todo-item"
        :class="{
            'todo-item--full': withFullTitle,
            'is-done': todo.isDone,
        }"
        :aria-pressed="todo.isDone"
        :disabled="isSaving"
        @click="toggle"
    >
        <span class="todo-item__check">
            <Check v-if="todo.isDone" :size="20" aria-hidden="true" />
        </span>
        <span class="todo-item__title">{{ todo.title }}</span>
    </button>
</template>

<style lang="scss">
@use 'mixins';

.todo-item {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    min-width: 0;
    height: 50px;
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

    &--full {
        height: auto;
        min-height: 50px;
        padding: 4px 8px;
    }

    &.is-done {
        color: var(--color-text-muted);
        text-decoration: line-through;
    }

    &__check {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 30px;
        height: 30px;
        border: 2px solid var(--color-accent);
        border-radius: 50%;
        color: var(--color-accent);
    }

    &__title {
        display: -webkit-box;
        min-width: 0;
        overflow: hidden;
        line-height: 1.3;
        overflow-wrap: anywhere;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;

        .todo-item--full & {
            display: block;
        }
    }
}
</style>
