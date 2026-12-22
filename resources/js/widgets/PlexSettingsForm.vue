<script setup lang="ts">
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseButton from '@/components/BaseButton.vue';
import CheckboxGroup from '@/components/CheckboxGroup.vue';
import type { MediaKind, PlexSettings } from '@/types';

const KINDS: MediaKind[] = ['movie', 'series', 'anime'];

const props = defineProps<{
    settings: PlexSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: PlexSettings];
}>();

const { t } = useI18n();
const kinds = ref([...props.settings.kinds]);

const options = computed(() =>
    KINDS.map((kind) => ({
        value: kind,
        label: t(`widgets.plex.kinds.${kind}`),
    })),
);
</script>

<template>
    <form class="dialog__form" @submit.prevent="emit('save', { kinds })">
        <CheckboxGroup
            v-model="kinds"
            :legend="$t('widgets.plex.whichKinds')"
            :options="options"
        />

        <p v-if="kinds.length === 0" role="alert">
            {{ $t('widgets.plex.noKinds') }}
        </p>

        <div class="dialog__actions">
            <BaseButton
                type="submit"
                :loading="isSaving"
                :disabled="isSaving || kinds.length === 0"
            >
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </form>
</template>
