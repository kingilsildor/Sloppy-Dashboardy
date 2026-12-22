<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store, update } from '@/routes/recipes';
import type { Recipe } from '@/types';

defineProps<{
    recipe?: Recipe;
}>();

const emit = defineEmits<{
    saved: [];
    remove: [];
}>();
</script>

<template>
    <Form
        v-bind="recipe ? update.form(recipe.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        class="dialog__form recipe-form"
        @success="emit('saved')"
    >
        <TextField
            name="name"
            :label="$t('recipes.form.name')"
            :default-value="recipe?.name"
            :error="errors.name"
            autocomplete="off"
            maxlength="100"
            required
            :focus="!recipe"
        />

        <div class="recipe-form__numbers">
            <TextField
                name="minutes"
                type="number"
                :label="$t('recipes.form.minutes')"
                :default-value="recipe?.minutes?.toString()"
                :error="errors.minutes"
                min="1"
                max="1440"
            />
            <TextField
                name="servings"
                type="number"
                :label="$t('recipes.form.servings')"
                :default-value="recipe?.servings?.toString()"
                :error="errors.servings"
                min="1"
                max="50"
            />
        </div>

        <TextField
            name="ingredients"
            multiline
            :label="$t('recipes.form.ingredients')"
            :default-value="recipe?.ingredients.join('\n')"
            :error="errors.ingredients"
            maxlength="5000"
            required
        />
        <TextField
            name="steps"
            multiline
            :label="$t('recipes.form.steps')"
            :default-value="recipe?.steps.join('\n')"
            :error="errors.steps"
            maxlength="10000"
            required
        />

        <div class="dialog__actions recipe-form__actions">
            <BaseButton
                v-if="recipe"
                variant="secondary"
                :loading="processing"
                @click="emit('remove')"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>

<style lang="scss">
@use 'mixins';

.recipe-form {
    @include mixins.from-tablet {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
        gap: 20px 32px;
    }

    &__numbers {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    &__actions {
        grid-column: 1 / -1;
    }
}
</style>
