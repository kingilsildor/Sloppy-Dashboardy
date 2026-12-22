<script setup lang="ts">
import { computed } from 'vue';
import { useAgendaLabels } from '@/composables/useAgendaLabels';
import type { AgendaEvent } from '@/types';

const props = defineProps<{
    event: AgendaEvent;
    wrapping?: boolean;
}>();

const { getTimeLabel } = useAgendaLabels();

const details = computed(() =>
    [
        getTimeLabel(props.event),
        props.event.calendars.join(', '),
        props.event.location,
    ]
        .filter(Boolean)
        .join(' · '),
);
</script>

<template>
    <div class="agenda-item" :class="{ 'agenda-item--wrapping': wrapping }">
        <p class="agenda-item__title">
            {{ event.title || $t('agenda.untitled') }}
        </p>
        <p class="agenda-item__details">{{ details }}</p>
    </div>
</template>

<style lang="scss">
.agenda-item {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    height: 45px;
    padding-left: 12px;
    border-left: 3px solid var(--color-accent);

    &--wrapping {
        height: auto;
        min-height: 45px;
    }

    &__title,
    &__details {
        overflow: hidden;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;

        .agenda-item--wrapping > & {
            overflow-wrap: anywhere;
            white-space: normal;
        }
    }

    &__title {
        font-weight: 600;
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
