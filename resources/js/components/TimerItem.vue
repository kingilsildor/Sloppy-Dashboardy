<script setup lang="ts">
import { X } from '@lucide/vue';
import IconButton from '@/components/IconButton.vue';
import { useReminders } from '@/composables/useReminders';
import type { RunningTimer } from '@/composables/useRunningTimers';

defineProps<{
    timer: RunningTimer;
}>();

const { dismiss, snooze } = useReminders();
</script>

<template>
    <div class="timer-item">
        <p class="timer-item__text">
            <span class="timer-item__remaining">{{ timer.remaining }}</span>
            <span v-if="timer.reminder.title" class="timer-item__title">
                {{ timer.reminder.title }}
            </span>
        </p>
        <IconButton
            :label="$t('timers.extend')"
            @click="snooze(timer.reminder)"
        >
            <span class="timer-item__extend">+1</span>
        </IconButton>
        <IconButton
            :label="$t('timers.cancel')"
            @click="dismiss(timer.reminder)"
        >
            <X :size="20" />
        </IconButton>
    </div>
</template>

<style lang="scss">
.timer-item {
    display: flex;
    align-items: center;
    height: 50px;
    padding: 0 0 0 8px;

    &__text {
        display: flex;
        flex-grow: 1;
        align-items: baseline;
        gap: 12px;
        min-width: 0;
    }

    &__remaining {
        font-size: var(--text-lg);
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    &__extend {
        font-weight: 600;
    }

    &__title {
        min-width: 0;
        overflow: hidden;
        color: var(--color-text-muted);
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
