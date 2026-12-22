<script setup lang="ts">
import {
    DialogContent,
    DialogDescription,
    DialogOverlay,
    DialogPortal,
    DialogRoot,
    DialogTitle,
    DialogTrigger,
} from 'reka-ui';

defineProps<{
    title: string;
    description?: string;
    wide?: boolean;
}>();

const isOpen = defineModel<boolean>('open', { default: false });
</script>

<template>
    <DialogRoot v-model:open="isOpen">
        <DialogTrigger v-if="$slots.trigger" as-child>
            <slot name="trigger" />
        </DialogTrigger>

        <DialogPortal>
            <DialogOverlay class="dialog__overlay" />

            <DialogContent
                class="dialog"
                :class="{ 'dialog--wide': wide }"
                v-bind="description ? {} : { 'aria-describedby': undefined }"
            >
                <DialogTitle>{{ title }}</DialogTitle>
                <DialogDescription v-if="description">
                    {{ description }}
                </DialogDescription>

                <slot />
            </DialogContent>
        </DialogPortal>
    </DialogRoot>
</template>

<style lang="scss">
.dialog {
    position: fixed;
    top: 20px;
    left: 50%;
    z-index: 25;
    display: grid;
    gap: 12px;
    width: min(450px, 100% - 40px);
    max-height: calc(100dvh - 40px);
    padding: 24px;
    overflow-y: auto;
    overscroll-behavior: contain;
    border-radius: var(--radius-md);
    background: var(--color-surface);
    transform: translateX(-50%);

    &--wide {
        width: min(850px, 100% - 40px);
    }

    &__overlay {
        position: fixed;
        inset: 0;
        z-index: 20;
        background: rgb(0 0 0 / 50%);
    }

    &__form {
        display: grid;
        gap: 20px;
        margin-top: 8px;
    }

    &__actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 12px;
    }
}
</style>
