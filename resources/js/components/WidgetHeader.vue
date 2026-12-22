<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';

defineProps<{
    title: string;
    linkText: string;
    href: string;
}>();
</script>

<template>
    <div class="widget-header">
        <Link :href="href" class="widget-header__link">
            <h2 class="widget-header__title">{{ title }}</h2>
            <span class="widget-header__more">
                {{ linkText }}
                <ChevronRight :size="20" aria-hidden="true" />
            </span>
        </Link>
        <slot />
    </div>
</template>

<style lang="scss">
@use 'mixins';

.widget-header {
    display: flex;
    flex-shrink: 0;
    gap: 4px;

    &__link {
        display: flex;
        flex-grow: 1;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-width: 0;
        height: 45px;
        padding: 0 8px;
        border-radius: var(--radius-sm);
        color: var(--color-text);
        text-decoration: none;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__title {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__more {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        gap: 4px;
        color: var(--color-accent);
        font-size: var(--text-sm);
        font-weight: 600;
    }
}
</style>
