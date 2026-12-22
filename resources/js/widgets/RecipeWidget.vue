<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Shuffle } from '@lucide/vue';
import { computed, ref } from 'vue';
import IconButton from '@/components/IconButton.vue';
import RecipeDetails from '@/components/RecipeDetails.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useNow } from '@/composables/useNow';
import { usePolledJson } from '@/composables/usePolledJson';
import { index, list } from '@/routes/recipes';
import type { RecipeSummary } from '@/types';
import { getDayNumber } from '@/widgets/dayNumber';

const { data, hasFailed, start } = usePolledJson<RecipeSummary[]>(
    list.url(),
    60_000,
);

void start();

const now = useNow();
const skipped = ref(0);

const recipe = computed(() =>
    data.value?.at(
        (getDayNumber(now.value) + skipped.value) % data.value.length,
    ),
);
</script>

<template>
    <div class="recipe-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.recipe.title')"
            :link-text="$t('widgets.recipe.all')"
        >
            <IconButton
                v-if="data && data.length > 1"
                :label="$t('widgets.recipe.another')"
                @click="skipped++"
            >
                <Shuffle :size="20" />
            </IconButton>
        </WidgetHeader>

        <p v-if="hasFailed" class="recipe-widget__message">
            {{ $t('widgets.recipe.failed') }}
        </p>

        <p v-else-if="!data" class="recipe-widget__message">
            {{ $t('widgets.recipe.loading') }}
        </p>

        <p v-else-if="!recipe" class="recipe-widget__message">
            {{ $t('recipes.empty') }}
        </p>

        <Link
            v-else
            :href="index.url({ query: { recipe: recipe.id } })"
            class="recipe-widget__recipe"
        >
            <span class="recipe-widget__name">{{ recipe.name }}</span>
            <RecipeDetails :recipe="recipe" />
        </Link>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.recipe-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        margin: auto;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__recipe {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        gap: 8px;
        justify-content: center;
        min-height: 0;
        padding: 0 8px;
        overflow: hidden;
        border-radius: var(--radius-sm);
        color: inherit;
        text-decoration: none;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__name {
        display: -webkit-box;
        overflow: hidden;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        font-size: clamp(1rem, 12cqh, 1.75rem);
        font-weight: 600;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }
}
</style>
