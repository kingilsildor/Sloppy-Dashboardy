<script setup lang="ts">
import { Head, router, usePage, usePoll } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { computed, nextTick, ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import IconButton from '@/components/IconButton.vue';
import RecipeDetails from '@/components/RecipeDetails.vue';
import RecipeForm from '@/components/RecipeForm.vue';
import { destroy } from '@/routes/recipes';
import type { Recipe } from '@/types';

const props = defineProps<{
    recipes: Recipe[];
}>();

usePoll(60_000);

const requestedId = new URLSearchParams(usePage().url.split('?')[1]).get(
    'recipe',
);
const selectedId = ref(Number(requestedId));
const isAdding = ref(false);
const editedRecipe = ref<Recipe | null>(null);
const removedRecipe = ref<Recipe | null>(null);
const isRemoving = ref(false);

const selectedRecipe = computed(
    () =>
        props.recipes.find(({ id }) => id === selectedId.value) ??
        props.recipes[0],
);

const showNewRecipe = async () => {
    isAdding.value = false;
    await nextTick();
    selectedId.value = Math.max(...props.recipes.map(({ id }) => id));
};

const askToRemove = () => {
    removedRecipe.value = editedRecipe.value;
    editedRecipe.value = null;
};

const removeRecipe = (recipe: Recipe) =>
    router.delete(destroy.url(recipe.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isRemoving.value = true),
        onFinish: () => {
            isRemoving.value = false;
            removedRecipe.value = null;
        },
    });
</script>

<template>
    <Head :title="$t('recipes.title')" />

    <Teleport to="#app-header-actions" defer>
        <BaseButton @click="isAdding = true">
            {{ $t('recipes.add') }}
        </BaseButton>
    </Teleport>

    <div class="recipes-page">
        <section class="recipes-page__panel recipes-page__panel--list">
            <h1>{{ $t('recipes.title') }}</h1>

            <p v-if="recipes.length === 0" class="recipes-page__empty">
                {{ $t('recipes.empty') }}
            </p>

            <ul v-else class="recipes-page__list">
                <li v-for="recipe in recipes" :key="recipe.id">
                    <button
                        type="button"
                        class="recipes-page__recipe"
                        :aria-pressed="recipe.id === selectedRecipe?.id"
                        @click="selectedId = recipe.id"
                    >
                        {{ recipe.name }}
                    </button>
                </li>
            </ul>
        </section>

        <article v-if="selectedRecipe" class="recipes-page__panel">
            <header class="recipes-page__header">
                <div class="recipes-page__heading">
                    <h2>{{ selectedRecipe.name }}</h2>
                    <RecipeDetails :recipe="selectedRecipe" />
                </div>
                <IconButton
                    :label="
                        $t('recipes.editRecipe', {
                            recipe: selectedRecipe.name,
                        })
                    "
                    @click="editedRecipe = selectedRecipe"
                >
                    <Pencil :size="20" />
                </IconButton>
            </header>

            <div class="recipes-page__content">
                <section>
                    <h3>{{ $t('recipes.ingredients') }}</h3>
                    <ul class="recipes-page__lines">
                        <li
                            v-for="(
                                ingredient, index
                            ) in selectedRecipe.ingredients"
                            :key="index"
                        >
                            {{ ingredient }}
                        </li>
                    </ul>
                </section>
                <section>
                    <h3>{{ $t('recipes.steps') }}</h3>
                    <ol class="recipes-page__lines">
                        <li
                            v-for="(step, index) in selectedRecipe.steps"
                            :key="index"
                        >
                            {{ step }}
                        </li>
                    </ol>
                </section>
            </div>
        </article>

        <BaseDialog v-model:open="isAdding" :title="$t('recipes.add')" wide>
            <RecipeForm @saved="showNewRecipe" />
        </BaseDialog>

        <BaseDialog
            v-if="editedRecipe"
            :open="true"
            :title="$t('recipes.edit')"
            wide
            @update:open="editedRecipe = null"
        >
            <RecipeForm
                :recipe="editedRecipe"
                @saved="editedRecipe = null"
                @remove="askToRemove"
            />
        </BaseDialog>

        <BaseDialog
            v-if="removedRecipe"
            :open="true"
            :title="$t('recipes.removeTitle', { recipe: removedRecipe.name })"
            :description="$t('recipes.removeDescription')"
            @update:open="removedRecipe = null"
        >
            <div class="dialog__actions">
                <BaseButton variant="secondary" @click="removedRecipe = null">
                    {{ $t('common.cancel') }}
                </BaseButton>
                <BaseButton
                    variant="danger"
                    :loading="isRemoving"
                    @click="removeRecipe(removedRecipe)"
                >
                    {{ $t('common.delete') }}
                </BaseButton>
            </div>
        </BaseDialog>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.recipes-page {
    display: grid;
    align-items: start;
    gap: 16px;

    @media (min-width: 900px) {
        grid-template-columns: 1fr 3fr;
    }

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
        min-width: 0;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);

        &--list {
            @media (min-width: 900px) {
                position: sticky;
                top: 16px;
                max-height: calc(100dvh - 90px);
                overflow-y: auto;
            }
        }
    }

    &__header {
        display: flex;
        align-items: start;
        gap: 16px;
    }

    &__heading {
        display: grid;
        flex-grow: 1;
        gap: 4px;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    &__empty {
        color: var(--color-text-muted);
    }

    &__list {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 4px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__recipe {
        width: 100%;
        min-height: 45px;
        padding: 8px 12px;
        border: 1px solid transparent;
        border-radius: var(--radius-sm);
        background: none;
        overflow-wrap: anywhere;
        text-align: left;
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }

        &[aria-pressed='true'] {
            border-color: var(--color-accent);
        }
    }

    &__content {
        display: grid;
        gap: 24px 32px;

        @include mixins.from-tablet {
            grid-template-columns: minmax(0, 2fr) minmax(0, 3fr);
        }
    }

    &__lines {
        display: grid;
        gap: 8px;
        margin: 12px 0 0;
        padding-left: 24px;
        font-size: var(--text-lg);
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
}
</style>
