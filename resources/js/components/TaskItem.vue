<script setup lang="ts">
import { Check } from '@lucide/vue';
import { useTaskLabels } from '@/composables/useTaskLabels';
import type { Task } from '@/types';

defineProps<{
    task: Task;
    withRecurrence?: boolean;
    withoutRoom?: boolean;
}>();

const emit = defineEmits<{
    complete: [];
}>();

const { getDueLabel, getRecurrenceLabel, getAssigneeLabel } = useTaskLabels();
</script>

<template>
    <button
        type="button"
        class="task-item"
        :disabled="task.isDoneForToday"
        :aria-label="
            $t(
                task.isDoneForToday
                    ? 'tasks.doneForToday'
                    : 'tasks.completeTask',
                { task: task.title },
            )
        "
        @click="emit('complete')"
    >
        <span class="task-item__check">
            <Check v-if="task.isDoneForToday" :size="20" aria-hidden="true" />
        </span>

        <span class="task-item__text">
            <span class="task-item__title">{{ task.title }}</span>
            <span class="task-item__details">
                <template v-if="task.room && !withoutRoom">
                    {{ task.room.name }} ·
                </template>
                {{ getAssigneeLabel(task) }}
                <template v-if="withRecurrence">
                    · {{ getRecurrenceLabel(task) }}
                </template>
            </span>
        </span>

        <span
            class="task-item__due"
            :class="{ 'task-item__due--late': task.daysUntilDue < 0 }"
        >
            {{ getDueLabel(task) }}
        </span>
    </button>
</template>

<style lang="scss">
@use 'mixins';

.task-item {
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

    &:disabled {
        background: none;
        cursor: default;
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

    &__text {
        flex-grow: 1;
        min-width: 0;
    }

    &__title,
    &__details {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__title {
        font-weight: 600;
        line-height: 1.3;
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        line-height: 1.3;
    }

    &__due {
        flex-shrink: 0;
        color: var(--color-text-muted);
        font-size: var(--text-sm);

        &--late {
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            background: var(--color-danger);
            color: var(--color-on-danger);
            font-weight: 600;
        }
    }
}
</style>
