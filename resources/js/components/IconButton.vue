<script setup lang="ts">
defineProps<{
    label: string;
}>();
</script>

<template>
    <button type="button" class="icon-button" :aria-label="label">
        <slot />
    </button>
</template>

<style lang="scss">
@use 'mixins';

.icon-button {
    display: grid;
    flex-shrink: 0;
    place-items: center;
    min-width: 45px;
    height: 45px;
    padding: 0;
    border: 0;
    border-radius: var(--radius-sm);
    background: none;
    color: var(--color-text-muted);
    cursor: pointer;

    @include mixins.focus-ring;

    @include mixins.hover {
        background: var(--color-background);
    }

    &:active {
        background: var(--color-border);
    }
}
</style>
