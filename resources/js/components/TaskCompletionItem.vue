<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Check, Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { destroy } from '@/routes/tasks/completions';
import type { TaskCompletion } from '@/types';

const props = defineProps<{
    completion: TaskCompletion;
    withDate?: boolean;
}>();

const emit = defineEmits<{
    undone: [];
}>();

const dateLocale = useDateLocale();
const isUndoing = ref(false);

const completedAt = computed(() =>
    new Date(props.completion.completedAt).toLocaleString(dateLocale.value, {
        ...(props.withDate && {
            weekday: 'short',
            day: 'numeric',
            month: 'short',
        }),
        hour: '2-digit',
        minute: '2-digit',
    }),
);

const undo = () =>
    router.delete(destroy.url(props.completion.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isUndoing.value = true),
        onSuccess: () => emit('undone'),
        onFinish: () => (isUndoing.value = false),
    });
</script>

<template>
    <div class="task-completion-item">
        <Check
            :size="20"
            class="task-completion-item__check"
            aria-hidden="true"
        />

        <div class="task-completion-item__text">
            <p class="task-completion-item__title">{{ completion.title }}</p>
            <p class="task-completion-item__details">
                {{ completion.performer }} · {{ completedAt }}
            </p>
        </div>

        <button
            v-if="completion.canBeUndone"
            type="button"
            class="task-completion-item__undo"
            :disabled="isUndoing"
            :aria-label="$t('tasks.undoTask', { task: completion.title })"
            @click="undo"
        >
            <Undo2 :size="20" aria-hidden="true" />
            {{ $t('tasks.undo') }}
        </button>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.task-completion-item {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    height: 50px;
    padding-left: 8px;

    &__check {
        flex-shrink: 0;
        width: 30px;
        color: var(--color-accent);
    }

    &__text {
        flex-grow: 1;
        min-width: 0;
        color: var(--color-text-muted);
        line-height: 1.3;
    }

    &__title,
    &__details {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__details {
        font-size: var(--text-sm);
    }

    &__undo {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        gap: 6px;
        height: 45px;
        padding: 0 8px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-accent);
        font-size: var(--text-sm);
        font-weight: 600;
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
