<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import FlashToast from '@/components/FlashToast.vue';
import ReminderBar from '@/components/ReminderBar.vue';
import ScreenSaver from '@/components/ScreenSaver.vue';
import UserMenu from '@/components/UserMenu.vue';
import { dashboard } from '@/routes';
</script>

<template>
    <div class="app-layout">
        <header class="app-layout__header">
            <Link :href="dashboard()" class="app-layout__brand">
                Sloppy Dashboardy
            </Link>

            <div id="app-header-profiles" class="app-layout__profiles" />

            <div class="app-layout__actions">
                <div id="app-header-actions" class="app-layout__actions" />
                <UserMenu />
            </div>
        </header>

        <main class="app-layout__main">
            <slot />
        </main>
    </div>

    <FlashToast />
    <ScreenSaver />
    <ReminderBar />
</template>

<style lang="scss">
@use 'mixins';

.app-layout {
    max-width: 1600px;
    margin: 0 auto;
    padding: env(safe-area-inset-top, 0px)
        max(20px, env(safe-area-inset-right, 0px)) 0
        max(20px, env(safe-area-inset-left, 0px));

    &__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px 20px;
        padding: 12px 0;
    }

    &__profiles {
        flex-grow: 1;
        min-width: 0;
    }

    &__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    &__brand {
        border-radius: var(--radius-sm);
        color: var(--color-text);
        font-size: var(--text-lg);
        font-weight: 600;
        text-decoration: none;

        @include mixins.focus-ring;
    }

    &__main {
        padding: 4px 0 20px;
    }
}
</style>
