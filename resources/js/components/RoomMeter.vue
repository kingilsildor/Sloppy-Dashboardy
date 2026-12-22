<script setup lang="ts">
import { computed } from 'vue';
import type { Room } from '@/types';

const props = defineProps<{
    room: Room;
}>();

const level = computed(() => {
    if (props.room.dirtiness === null) {
        return 'noTasks';
    }

    if (props.room.dirtiness >= 80) {
        return 'dirty';
    }

    return props.room.dirtiness >= 40 ? 'fair' : 'clean';
});
</script>

<template>
    <span class="room-meter" :class="`room-meter--${level}`">
        <span class="room-meter__text">
            <span class="room-meter__name">{{ room.name }}</span>
            <span class="room-meter__level">
                {{ $t(`rooms.levels.${level}`) }}
            </span>
        </span>
        <progress
            class="room-meter__bar"
            :value="room.dirtiness ?? 0"
            max="100"
            :aria-label="$t('rooms.dirtiness', { room: room.name })"
        />
    </span>
</template>

<style lang="scss">
.room-meter {
    display: block;
    width: 100%;
    min-width: 0;

    &__text {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 12px;
    }

    &__name {
        min-width: 0;
        overflow: hidden;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__level {
        flex-shrink: 0;
        color: var(--color-text-muted);
        font-size: var(--text-sm);

        .room-meter--dirty & {
            color: var(--color-danger);
            font-weight: 600;
        }
    }

    &__bar {
        display: block;
        width: 100%;
        height: 6px;
        margin-top: 4px;
        accent-color: var(--color-accent);

        .room-meter--dirty & {
            accent-color: var(--color-danger);
        }
    }
}
</style>
