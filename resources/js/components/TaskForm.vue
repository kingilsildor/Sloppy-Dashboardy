<script setup lang="ts">
import { Form, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseButton from '@/components/BaseButton.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import TextField from '@/components/TextField.vue';
import { store, update } from '@/routes/tasks';
import type {
    HouseholdMember,
    Room,
    Task,
    TaskAssignment,
    TaskRecurrence,
    TaskWeight,
} from '@/types';

const props = defineProps<{
    task?: Task;
    members: HouseholdMember[];
    rooms: Room[];
    roomId?: number;
    today: string;
}>();

const emit = defineEmits<{
    saved: [];
    remove: [];
}>();

const { t } = useI18n();
const page = usePage();

const recurrence = ref<TaskRecurrence>(props.task?.recurrence ?? 'daily');
const weight = ref<TaskWeight>(props.task?.weight ?? 'normal');
const assignment = ref<TaskAssignment>(props.task?.assignment ?? 'anyone');
const selectedRoomId = ref(String(props.task?.room?.id ?? props.roomId ?? ''));
const assignedUserId = ref(
    String(props.task?.assignee?.id ?? page.props.auth.user.id),
);

const recurrenceOptions = computed<{ value: TaskRecurrence; label: string }[]>(
    () => [
        { value: 'daily', label: t('tasks.form.daily') },
        { value: 'weekly', label: t('tasks.form.weekly') },
        { value: 'interval', label: t('tasks.form.interval') },
    ],
);

const weightOptions = computed<{ value: TaskWeight; label: string }[]>(() => [
    { value: 'light', label: t('tasks.form.light') },
    { value: 'normal', label: t('tasks.form.normal') },
    { value: 'heavy', label: t('tasks.form.heavy') },
]);

const assignmentOptions = computed<{ value: TaskAssignment; label: string }[]>(
    () => [
        { value: 'anyone', label: t('tasks.form.anyone') },
        { value: 'rotation', label: t('tasks.form.rotation') },
        { value: 'person', label: t('tasks.form.person') },
    ],
);

const roomOptions = computed(() => [
    { value: '', label: t('tasks.form.noRoom') },
    ...props.rooms.map(({ id, name }) => ({ value: String(id), label: name })),
]);

const memberOptions = computed(() =>
    props.members.map(({ id, name }) => ({ value: String(id), label: name })),
);
</script>

<template>
    <Form
        v-bind="task ? update.form(task.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        class="dialog__form task-form"
        @success="emit('saved')"
    >
        <TextField
            name="title"
            :label="$t('tasks.form.title')"
            :default-value="task?.title"
            :error="errors.title"
            autocomplete="off"
            maxlength="100"
            required
            :focus="!task"
        />

        <ChoiceGroup
            v-model="recurrence"
            name="recurrence"
            :legend="$t('tasks.form.recurrence')"
            :options="recurrenceOptions"
        />

        <TextField
            v-if="recurrence === 'interval'"
            name="interval_days"
            type="number"
            :label="$t('tasks.form.intervalDays')"
            :default-value="String(task?.intervalDays ?? 3)"
            :error="errors.interval_days"
            min="2"
            max="365"
            required
        />

        <TextField
            name="due_on"
            type="date"
            :label="
                $t(
                    recurrence === 'weekly'
                        ? 'tasks.form.dueOnWeekly'
                        : 'tasks.form.dueOn',
                )
            "
            :default-value="task?.dueOn ?? today"
            :error="errors.due_on"
            required
        />

        <ChoiceGroup
            v-model="weight"
            name="weight"
            :legend="$t('tasks.form.weight')"
            :options="weightOptions"
        />

        <ChoiceGroup
            v-if="rooms.length > 0"
            v-model="selectedRoomId"
            name="room_id"
            :legend="$t('tasks.form.room')"
            :options="roomOptions"
        />

        <ChoiceGroup
            v-model="assignment"
            name="assignment"
            :legend="$t('tasks.form.assignment')"
            :options="assignmentOptions"
        />

        <ChoiceGroup
            v-if="assignment === 'person'"
            v-model="assignedUserId"
            name="assigned_user_id"
            :legend="$t('tasks.form.assignee')"
            :options="memberOptions"
        />

        <div class="dialog__actions">
            <BaseButton
                v-if="task"
                variant="secondary"
                :loading="processing"
                @click="emit('remove')"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>

<style lang="scss">
@use 'mixins';

.task-form {
    @include mixins.from-tablet {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 20px 32px;
    }

    .dialog__actions {
        position: sticky;
        bottom: -24px;
        grid-column: 1 / -1;
        margin: 0 -24px -24px;
        padding: 12px 24px 24px;
        background: var(--color-surface);
    }
}
</style>
