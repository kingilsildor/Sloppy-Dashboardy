<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import { store } from '@/routes/tasks/completions';
import type { HouseholdMember, Task } from '@/types';

const props = defineProps<{
    task: Task;
    members: HouseholdMember[];
}>();

const emit = defineEmits<{
    close: [];
    completed: [];
}>();

const isSaving = ref(false);

const sortedMembers = computed(() =>
    props.members.toSorted(
        (a, b) =>
            Number(b.id === props.task.assignee?.id) -
            Number(a.id === props.task.assignee?.id),
    ),
);

const complete = (member: HouseholdMember) =>
    router.post(
        store.url(props.task.id),
        { user_id: member.id, due_on: props.task.dueOn },
        {
            preserveScroll: true,
            preserveState: true,
            onStart: () => (isSaving.value = true),
            onSuccess: () => emit('completed'),
            onFinish: () => {
                isSaving.value = false;
                emit('close');
            },
        },
    );
</script>

<template>
    <BaseDialog
        :open="true"
        :title="$t('tasks.whoDidIt')"
        :description="task.title"
        @update:open="emit('close')"
    >
        <div class="task-completion-dialog">
            <BaseButton
                v-for="member in sortedMembers"
                :key="member.id"
                :variant="
                    member.id === task.assignee?.id ? 'primary' : 'secondary'
                "
                :loading="isSaving"
                class="task-completion-dialog__member"
                @click="complete(member)"
            >
                {{ member.name }}
            </BaseButton>
        </div>
    </BaseDialog>
</template>

<style lang="scss">
.task-completion-dialog {
    display: grid;
    gap: 12px;
    margin-top: 8px;

    &__member {
        min-height: 60px;
        overflow-wrap: anywhere;
    }
}
</style>
