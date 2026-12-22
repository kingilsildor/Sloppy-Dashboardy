<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import FlashToast from '@/components/FlashToast.vue';

defineProps<{
    title: string;
    description: string;
}>();
</script>

<template>
    <Head :title="$t(title)" />

    <main class="auth-layout">
        <p class="auth-layout__brand">Sloppy Dashboardy</p>

        <div class="auth-layout__panel">
            <header class="auth-layout__header">
                <h1>{{ $t(title) }}</h1>
                <p class="auth-layout__description">{{ $t(description) }}</p>
            </header>

            <slot />
        </div>
    </main>

    <FlashToast />
</template>

<style lang="scss">
@use 'mixins';

.auth-layout {
    display: grid;
    align-content: center;
    justify-items: center;
    gap: 24px;
    min-height: 100dvh;
    padding: 20px;

    &__brand {
        font-size: var(--text-lg);
        font-weight: 600;
    }

    &__panel {
        width: 100%;
        max-width: 420px;
        padding: 24px;
        border-radius: var(--radius-md);
        background: var(--color-surface);

        @include mixins.from-tablet {
            padding: 40px;
        }
    }

    &__header {
        display: grid;
        gap: 6px;
        margin-bottom: 24px;
    }

    &__description {
        color: var(--color-text-muted);
    }

    &__form {
        display: grid;
        gap: 20px;
    }

    &__status {
        margin-bottom: 20px;
        color: var(--color-accent);
        font-weight: 500;
    }

    &__remember {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    &__checkbox {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--color-accent);
    }

    &__links {
        display: grid;
        gap: 8px;
        margin-top: 24px;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
