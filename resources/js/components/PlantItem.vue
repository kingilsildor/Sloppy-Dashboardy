<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Droplet } from '@lucide/vue';
import { ref } from 'vue';
import { useReminders } from '@/composables/useReminders';
import { useTaskLabels } from '@/composables/useTaskLabels';
import { water } from '@/routes/plants';
import type { Plant } from '@/types';

const props = defineProps<{
    plant: Plant;
}>();

const emit = defineEmits<{
    watered: [];
}>();

const { getDueLabel } = useTaskLabels();
const { refresh } = useReminders();
const isSaving = ref(false);

const giveWater = () =>
    router.post(
        water.url(props.plant.id),
        {},
        {
            preserveScroll: true,
            preserveState: true,
            showProgress: false,
            onStart: () => (isSaving.value = true),
            onSuccess: () => {
                void refresh();
                emit('watered');
            },
            onFinish: () => (isSaving.value = false),
        },
    );
</script>

<template>
    <button
        type="button"
        class="plant-item"
        :class="{ 'is-due': plant.daysUntilDue <= 0 }"
        :aria-label="$t('plants.water', { plant: plant.name })"
        :disabled="isSaving"
        @click="giveWater"
    >
        <span class="plant-item__icon">
            <Droplet :size="20" aria-hidden="true" />
        </span>
        <span class="plant-item__name">{{ plant.name }}</span>
        <span class="plant-item__due">{{ getDueLabel(plant) }}</span>
    </button>
</template>

<style lang="scss">
@use 'mixins';

.plant-item {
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

    &__icon {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 30px;
        height: 30px;
        border: 2px solid var(--color-border);
        border-radius: 50%;
        color: var(--color-text-muted);

        .is-due & {
            border-color: var(--color-accent);
            background: var(--color-accent);
            color: var(--color-on-accent);
        }
    }

    &__name {
        flex-grow: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;

        .is-due & {
            font-weight: 600;
        }
    }

    &__due {
        flex-shrink: 0;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
