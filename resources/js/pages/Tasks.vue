<script setup lang="ts">
import { Head, router, usePoll } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import TaskCompletionDialog from '@/components/TaskCompletionDialog.vue';
import TaskCompletionItem from '@/components/TaskCompletionItem.vue';
import TaskForm from '@/components/TaskForm.vue';
import TaskItem from '@/components/TaskItem.vue';
import { destroy } from '@/routes/tasks';
import type { HouseholdMember, Room, Task, TaskCompletion } from '@/types';

const props = defineProps<{
    tasks: Task[];
    completions: TaskCompletion[];
    members: HouseholdMember[];
    rooms: Room[];
    today: string;
}>();

const { t } = useI18n();
const selectedMember = ref('household');
const isAdding = ref(false);
const completingTask = ref<Task | null>(null);
const editedTask = ref<Task | null>(null);
const removedTask = ref<Task | null>(null);
const isRemoving = ref(false);

usePoll(60_000);

const memberOptions = computed(() => [
    { value: 'household', label: t('profiles.household') },
    ...props.members.map(({ id, name }) => ({
        value: String(id),
        label: name,
    })),
]);
const visibleTasks = computed(() =>
    selectedMember.value === 'household'
        ? props.tasks
        : props.tasks.filter(
              ({ assignee }) => String(assignee?.id) === selectedMember.value,
          ),
);

const askToRemove = () => {
    removedTask.value = editedTask.value;
    editedTask.value = null;
};

const removeTask = (task: Task) =>
    router.delete(destroy.url(task.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isRemoving.value = true),
        onFinish: () => {
            isRemoving.value = false;
            removedTask.value = null;
        },
    });
</script>

<template>
    <Head :title="$t('tasks.title')" />

    <div class="tasks-page">
        <Teleport to="#app-header-actions" defer>
            <BaseButton @click="isAdding = true">
                {{ $t('tasks.add') }}
            </BaseButton>
        </Teleport>

        <section class="tasks-page__panel">
            <h1>{{ $t('tasks.title') }}</h1>

            <ChoiceGroup
                v-model="selectedMember"
                name="member"
                :legend="$t('profiles.scope')"
                :options="memberOptions"
            />

            <p v-if="visibleTasks.length === 0" class="tasks-page__empty">
                {{
                    $t(tasks.length === 0 ? 'tasks.empty' : 'tasks.emptyPerson')
                }}
            </p>

            <ul v-else class="tasks-page__list">
                <li
                    v-for="task in visibleTasks"
                    :key="task.id"
                    class="tasks-page__row"
                >
                    <TaskItem
                        :task="task"
                        with-recurrence
                        @complete="completingTask = task"
                    />
                    <button
                        type="button"
                        class="tasks-page__edit"
                        :aria-label="$t('tasks.editTask', { task: task.title })"
                        @click="editedTask = task"
                    >
                        <Pencil :size="20" />
                    </button>
                </li>
            </ul>
        </section>

        <section class="tasks-page__panel">
            <h2>{{ $t('tasks.recent') }}</h2>

            <p v-if="completions.length === 0" class="tasks-page__empty">
                {{ $t('tasks.noCompletions') }}
            </p>

            <ul v-else class="tasks-page__list">
                <li v-for="completion in completions" :key="completion.id">
                    <TaskCompletionItem :completion="completion" with-date />
                </li>
            </ul>
        </section>

        <TaskCompletionDialog
            v-if="completingTask"
            :task="completingTask"
            :members="members"
            @close="completingTask = null"
        />

        <BaseDialog v-model:open="isAdding" :title="$t('tasks.add')" wide>
            <TaskForm
                :members="members"
                :rooms="rooms"
                :today="today"
                @saved="isAdding = false"
            />
        </BaseDialog>

        <BaseDialog
            v-if="editedTask"
            :open="true"
            :title="$t('tasks.edit')"
            wide
            @update:open="editedTask = null"
        >
            <TaskForm
                :task="editedTask"
                :members="members"
                :rooms="rooms"
                :today="today"
                @saved="editedTask = null"
                @remove="askToRemove"
            />
        </BaseDialog>

        <BaseDialog
            v-if="removedTask"
            :open="true"
            :title="$t('tasks.removeTitle', { task: removedTask.title })"
            :description="$t('tasks.removeDescription')"
            @update:open="removedTask = null"
        >
            <div class="dialog__actions">
                <BaseButton variant="secondary" @click="removedTask = null">
                    {{ $t('common.cancel') }}
                </BaseButton>
                <BaseButton
                    variant="danger"
                    :loading="isRemoving"
                    @click="removeTask(removedTask)"
                >
                    {{ $t('common.delete') }}
                </BaseButton>
            </div>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.tasks-page {
    display: grid;
    align-items: start;
    gap: 16px;

    @media (min-width: 900px) {
        grid-template-columns: 3fr 2fr;
    }

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        min-width: 0;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);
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
        gap: 4px;
        min-width: 0;
    }

    &__edit {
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
