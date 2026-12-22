<script setup lang="ts">
withDefaults(
    defineProps<{
        type?: 'button' | 'submit';
        variant?: 'primary' | 'secondary' | 'danger';
        loading?: boolean;
    }>(),
    { type: 'button', variant: 'primary' },
);
</script>

<template>
    <button
        :type="type"
        :disabled="loading"
        :aria-busy="loading"
        class="button"
        :class="`button--${variant}`"
    >
        <slot />
    </button>
</template>

<style lang="scss">
@use 'mixins';

.button {
    min-height: 45px;
    padding: 8px 20px;
    border: 1px solid transparent;
    border-radius: var(--radius-sm);
    font-weight: 600;
    cursor: pointer;
    transition:
        background-color 150ms ease-out,
        transform 150ms ease-out;

    @include mixins.focus-ring;

    &:active {
        transform: scale(0.98);
    }

    &:disabled {
        opacity: 0.6;
        cursor: progress;
    }

    &--primary {
        background: var(--color-accent);
        color: var(--color-on-accent);

        @include mixins.hover {
            background: var(--color-accent-strong);
        }
    }

    &--secondary {
        border-color: var(--color-border);
        background: transparent;

        @include mixins.hover {
            background: var(--color-background);
        }
    }

    &--danger {
        background: var(--color-danger);
        color: var(--color-on-danger);

        @include mixins.hover {
            background: var(--color-danger-strong);
        }
    }
}
</style>
