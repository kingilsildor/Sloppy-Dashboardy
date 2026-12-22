<script setup lang="ts">
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseButton from '@/components/BaseButton.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import type { TodosSettings } from '@/types';

type Scope = 'personal' | 'household';

const props = defineProps<{
    settings: TodosSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: TodosSettings];
}>();

const { t } = useI18n();
const scope = ref<Scope>(props.settings.shared ? 'household' : 'personal');

const options = computed<{ value: Scope; label: string }[]>(() => [
    { value: 'personal', label: t('profiles.personal') },
    { value: 'household', label: t('profiles.household') },
]);
</script>

<template>
    <form
        class="dialog__form"
        @submit.prevent="emit('save', { shared: scope === 'household' })"
    >
        <ChoiceGroup
            v-model="scope"
            name="scope"
            :legend="$t('widgets.todos.scope')"
            :options="options"
        />

        <div class="dialog__actions">
            <BaseButton type="submit" :loading="isSaving">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </form>
</template>
