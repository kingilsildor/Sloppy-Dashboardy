<script setup lang="ts">
import { Head, usePoll } from '@inertiajs/vue3';
import AlarmPanel from '@/components/AlarmPanel.vue';
import TimerForm from '@/components/TimerForm.vue';
import TimerItem from '@/components/TimerItem.vue';
import TimerPresets from '@/components/TimerPresets.vue';
import { useRunningTimers } from '@/composables/useRunningTimers';
import type { Alarm } from '@/types';

defineProps<{
    alarms: Alarm[];
}>();

usePoll(60_000);

const timers = useRunningTimers();
</script>

<template>
    <Head :title="$t('nav.timers')" />

    <div class="timers-page">
        <section class="timers-page__panel">
            <h1>{{ $t('timers.title') }}</h1>

            <TimerPresets />
            <TimerForm />

            <p v-if="timers.length === 0" class="timers-page__empty">
                {{ $t('timers.empty') }}
            </p>

            <ul v-else class="timers-page__list">
                <li v-for="timer in timers" :key="timer.reminder.id">
                    <TimerItem :timer="timer" />
                </li>
            </ul>
        </section>

        <AlarmPanel :alarms="alarms" />
    </div>
</template>

<style lang="scss">
.timers-page {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 400px), 1fr));
    align-items: start;
    gap: 16px;

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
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
        margin: 0;
        padding: 0;
        list-style: none;
    }
}
</style>
