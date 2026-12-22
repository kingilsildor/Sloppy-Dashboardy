<script setup lang="ts">
import type { TransitMode } from '@/types';
import { transitModeIcons } from '@/widgets/transitModes';

defineProps<{
    mode: TransitMode;
    line: string;
}>();
</script>

<template>
    <span class="transit-badge">
        <component :is="transitModeIcons[mode]" :size="20" aria-hidden="true" />
        <span class="visually-hidden">
            {{ $t(`widgets.transit.modes.${mode}`) }}
        </span>
        <span class="transit-badge__line">{{ line }}</span>
    </span>
</template>

<style lang="scss">
.transit-badge {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    gap: 4px;
    min-width: 60px;
    max-width: 110px;
    height: 30px;
    padding: 0 8px;
    border-radius: var(--radius-sm);
    background: var(--color-accent);
    color: var(--color-on-accent);
    font-size: var(--text-sm);
    font-weight: 600;

    &__line {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
