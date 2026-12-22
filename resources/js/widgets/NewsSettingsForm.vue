<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import CheckboxGroup from '@/components/CheckboxGroup.vue';
import type { NewsSettings, NewsSource } from '@/types';
import { newsSources } from '@/widgets/newsSources';

const props = defineProps<{
    settings: NewsSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: NewsSettings];
}>();

const sources = ref([...props.settings.sources]);

const options = Object.entries(newsSources).map(([source, label]) => ({
    value: source as NewsSource,
    label,
}));
</script>

<template>
    <form class="dialog__form" @submit.prevent="emit('save', { sources })">
        <CheckboxGroup
            v-model="sources"
            :legend="$t('widgets.news.sources')"
            :options="options"
        />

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
