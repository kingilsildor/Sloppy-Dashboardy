<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { onUnmounted, ref } from 'vue';
import type { FlashToast } from '@/types';

const toast = ref<FlashToast | null>(null);
let hideTimer: ReturnType<typeof setTimeout> | undefined;

const removeListener = router.on('flash', (event) => {
    const flashed = event.detail.flash.toast as FlashToast | undefined;

    if (!flashed) {
        return;
    }

    toast.value = flashed;
    clearTimeout(hideTimer);
    hideTimer = setTimeout(() => (toast.value = null), 5000);
});

onUnmounted(() => {
    removeListener();
    clearTimeout(hideTimer);
});
</script>

<template>
    <div role="status" class="flash-toast">
        <Transition name="flash-toast">
            <p
                v-if="toast"
                class="flash-toast__message"
                :class="`flash-toast__message--${toast.type}`"
            >
                {{ toast.message }}
            </p>
        </Transition>
    </div>
</template>

<style lang="scss">
.flash-toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    left: 20px;
    z-index: 30;
    display: flex;
    justify-content: center;
    pointer-events: none;

    &__message {
        padding: 12px 20px;
        border-radius: var(--radius-sm);
        background: var(--color-text);
        color: var(--color-background);
        font-weight: 500;

        &--error {
            background: var(--color-danger);
            color: var(--color-on-danger);
        }
    }

    &-enter-active,
    &-leave-active {
        transition:
            opacity 200ms ease-out,
            transform 200ms ease-out;
    }

    &-enter-from,
    &-leave-to {
        opacity: 0;
        transform: translateY(10px);
    }
}
</style>
