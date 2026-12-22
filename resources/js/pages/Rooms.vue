<script setup lang="ts">
import { Head, router, usePage, usePoll } from '@inertiajs/vue3';
import { Pencil, Plus } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import IconButton from '@/components/IconButton.vue';
import RoomForm from '@/components/RoomForm.vue';
import RoomMeter from '@/components/RoomMeter.vue';
import TaskCompletionDialog from '@/components/TaskCompletionDialog.vue';
import TaskForm from '@/components/TaskForm.vue';
import TaskItem from '@/components/TaskItem.vue';
import { destroy } from '@/routes/rooms';
import type { HouseholdMember, Room, Task } from '@/types';

const props = defineProps<{
    rooms: Room[];
    tasks: Task[];
    members: HouseholdMember[];
    today: string;
}>();

usePoll(60_000);

const requestedId = new URLSearchParams(usePage().url.split('?')[1]).get(
    'room',
);
const selectedId = ref(Number(requestedId));
const isAddingRoom = ref(false);
const isAddingTask = ref(false);
const editedRoom = ref<Room | null>(null);
const removedRoom = ref<Room | null>(null);
const completingTask = ref<Task | null>(null);
const isRemoving = ref(false);

const selectedRoom = computed(
    () =>
        props.rooms.find(({ id }) => id === selectedId.value) ?? props.rooms[0],
);
const roomTasks = computed(() =>
    props.tasks.filter(({ room }) => room?.id === selectedRoom.value?.id),
);

const showNewRoom = async () => {
    isAddingRoom.value = false;
    await nextTick();
    selectedId.value = Math.max(...props.rooms.map(({ id }) => id));
};

const askToRemove = () => {
    removedRoom.value = editedRoom.value;
    editedRoom.value = null;
};

const removeRoom = (room: Room) =>
    router.delete(destroy.url(room.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isRemoving.value = true),
        onFinish: () => {
            isRemoving.value = false;
            removedRoom.value = null;
        },
    });
</script>

<template>
    <Head :title="$t('rooms.title')" />

    <Teleport to="#app-header-actions" defer>
        <BaseButton @click="isAddingRoom = true">
            {{ $t('rooms.add') }}
        </BaseButton>
    </Teleport>

    <div class="rooms-page">
        <section class="rooms-page__panel">
            <h1>{{ $t('rooms.title') }}</h1>

            <p v-if="rooms.length === 0" class="rooms-page__empty">
                {{ $t('rooms.empty') }}
            </p>

            <ul v-else class="rooms-page__list">
                <li v-for="room in rooms" :key="room.id">
                    <button
                        type="button"
                        class="rooms-page__room"
                        :aria-pressed="room.id === selectedRoom?.id"
                        @click="selectedId = room.id"
                    >
                        <RoomMeter :room="room" />
                    </button>
                </li>
            </ul>
        </section>

        <section v-if="selectedRoom" class="rooms-page__panel">
            <header class="rooms-page__header">
                <h2 class="rooms-page__title">{{ selectedRoom.name }}</h2>
                <IconButton
                    :label="$t('rooms.editRoom', { room: selectedRoom.name })"
                    @click="editedRoom = selectedRoom"
                >
                    <Pencil :size="20" />
                </IconButton>
                <IconButton
                    :label="$t('tasks.add')"
                    @click="isAddingTask = true"
                >
                    <Plus :size="20" />
                </IconButton>
            </header>

            <p v-if="roomTasks.length === 0" class="rooms-page__empty">
                {{ $t('rooms.noTasks') }}
            </p>

            <ul v-else class="rooms-page__list">
                <li v-for="task in roomTasks" :key="task.id">
                    <TaskItem
                        :task="task"
                        with-recurrence
                        without-room
                        @complete="completingTask = task"
                    />
                </li>
            </ul>
        </section>

        <TaskCompletionDialog
            v-if="completingTask"
            :task="completingTask"
            :members="members"
            @close="completingTask = null"
        />

        <BaseDialog v-model:open="isAddingRoom" :title="$t('rooms.add')">
            <RoomForm @saved="showNewRoom" />
        </BaseDialog>

        <BaseDialog v-model:open="isAddingTask" :title="$t('tasks.add')" wide>
            <TaskForm
                :members="members"
                :rooms="rooms"
                :room-id="selectedRoom?.id"
                :today="today"
                @saved="isAddingTask = false"
            />
        </BaseDialog>

        <BaseDialog
            v-if="editedRoom"
            :open="true"
            :title="$t('rooms.edit')"
            @update:open="editedRoom = null"
        >
            <RoomForm
                :room="editedRoom"
                @saved="editedRoom = null"
                @remove="askToRemove"
            />
        </BaseDialog>

        <BaseDialog
            v-if="removedRoom"
            :open="true"
            :title="$t('rooms.removeTitle', { room: removedRoom.name })"
            :description="$t('rooms.removeDescription')"
            @update:open="removedRoom = null"
        >
            <div class="dialog__actions">
                <BaseButton variant="secondary" @click="removedRoom = null">
                    {{ $t('common.cancel') }}
                </BaseButton>
                <BaseButton
                    variant="danger"
                    :loading="isRemoving"
                    @click="removeRoom(removedRoom)"
                >
                    {{ $t('common.delete') }}
                </BaseButton>
            </div>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.rooms-page {
    display: grid;
    align-items: start;
    gap: 16px;

    @media (min-width: 900px) {
        grid-template-columns: 2fr 3fr;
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

    &__header {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    &__title {
        flex-grow: 1;
        min-width: 0;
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
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__room {
        display: block;
        width: 100%;
        min-height: 55px;
        padding: 8px 12px;
        border: 1px solid transparent;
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

        &[aria-pressed='true'] {
            border-color: var(--color-accent);
        }
    }
}
</style>
