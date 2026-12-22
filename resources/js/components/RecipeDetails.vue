<script setup lang="ts">
import { Clock, Users } from '@lucide/vue';
import type { RecipeSummary } from '@/types';

defineProps<{
    recipe: RecipeSummary;
}>();
</script>

<template>
    <p v-if="recipe.minutes || recipe.servings" class="recipe-details">
        <span v-if="recipe.minutes" class="recipe-details__item">
            <Clock :size="20" aria-hidden="true" />
            {{ $t('recipes.minutes', { minutes: recipe.minutes }) }}
        </span>
        <span v-if="recipe.servings" class="recipe-details__item">
            <Users :size="20" aria-hidden="true" />
            {{ $t('recipes.servings', recipe.servings) }}
        </span>
    </p>
</template>

<style lang="scss">
.recipe-details {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 16px;
    color: var(--color-text-muted);
    font-size: var(--text-sm);

    &__item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
}
</style>
