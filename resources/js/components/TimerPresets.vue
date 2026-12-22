<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import { useReminders } from '@/composables/useReminders';
import { store } from '@/routes/timers';

const PRESETS = [5, 10, 15];

const { refresh } = useReminders();
const isStarting = ref(false);

const startTimer = (minutes: number) =>
    router.post(
        store.url(),
        { minutes },
        {
            preserveScroll: true,
            preserveState: true,
            showProgress: false,
            onStart: () => (isStarting.value = true),
            onSuccess: () => void refresh(),
            onFinish: () => (isStarting.value = false),
        },
    );
</script>

<template>
    <div class="timer-presets">
        <BaseButton
            v-for="minutes in PRESETS"
            :key="minutes"
            variant="secondary"
            class="timer-presets__option"
            :loading="isStarting"
            @click="startTimer(minutes)"
        >
            {{ $t('timers.minutes', { minutes }) }}
        </BaseButton>
    </div>
</template>

<style lang="scss">
.timer-presets {
    display: grid;
    flex-shrink: 0;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;

    &__option {
        padding: 8px 4px;
    }
}
</style>
