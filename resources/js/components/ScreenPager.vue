<script setup lang="ts">
import { Plus } from '@lucide/vue';

defineProps<{
    screens: number[];
    newScreen: number | null;
}>();

const openScreen = defineModel<number>({ required: true });
</script>

<template>
    <nav class="screen-pager" :aria-label="$t('dashboard.screens')">
        <button
            v-for="(screen, index) in screens"
            :key="screen"
            type="button"
            class="screen-pager__button"
            :aria-label="$t('dashboard.screen', { number: index + 1 })"
            :aria-current="screen === openScreen"
            @click="openScreen = screen"
        >
            <span class="screen-pager__dot" />
        </button>
        <button
            v-if="newScreen !== null"
            type="button"
            class="screen-pager__button"
            :aria-label="$t('dashboard.newScreen')"
            @click="openScreen = newScreen"
        >
            <Plus :size="20" />
        </button>
    </nav>
</template>

<style lang="scss">
@use 'mixins';

.screen-pager {
    position: fixed;
    bottom: 0;
    left: 50%;
    display: flex;
    transform: translateX(-50%);

    &__button {
        display: grid;
        place-items: end center;
        width: 55px;
        height: 45px;
        padding: 0 0 6px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-text-muted);
        cursor: pointer;

        @include mixins.focus-ring;

        &:active {
            background: var(--color-border);
        }
    }

    &__dot {
        width: 10px;
        height: 10px;
        border-radius: 5px;
        background: var(--color-text-muted);

        [aria-current='true'] > & {
            width: 30px;
            background: var(--color-accent);
        }
    }
}
</style>
