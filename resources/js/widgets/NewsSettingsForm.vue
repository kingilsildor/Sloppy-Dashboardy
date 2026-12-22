<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import type { NewsSettings } from '@/types';
import { newsSources } from '@/widgets/newsSources';

const props = defineProps<{
    settings: NewsSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: NewsSettings];
}>();

const sources = ref([...props.settings.sources]);
</script>

<template>
    <form class="dialog__form" @submit.prevent="emit('save', { sources })">
        <fieldset class="news-settings-form__sources">
            <legend class="news-settings-form__legend">
                {{ $t('widgets.news.sources') }}
            </legend>
            <label
                v-for="(name, source) in newsSources"
                :key="source"
                class="news-settings-form__source"
            >
                <input
                    v-model="sources"
                    type="checkbox"
                    :value="source"
                    class="news-settings-form__checkbox"
                />
                {{ name }}
            </label>
        </fieldset>

        <p v-if="sources.length === 0" role="alert">
            {{ $t('widgets.news.noSources') }}
        </p>

        <div class="dialog__actions">
            <BaseButton
                type="submit"
                :loading="isSaving"
                :disabled="isSaving || sources.length === 0"
            >
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </form>
</template>

<style lang="scss">
.news-settings-form {
    &__sources {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin: 0;
        padding: 0;
        border: 0;
    }

    &__legend {
        margin-bottom: 8px;
        padding: 0;
        font-size: var(--text-sm);
        font-weight: 500;
    }

    &__source {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 45px;
        padding: 8px 16px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        cursor: pointer;

        &:has(:checked) {
            border-color: var(--color-accent);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__checkbox {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--color-accent);
    }
}
</style>
