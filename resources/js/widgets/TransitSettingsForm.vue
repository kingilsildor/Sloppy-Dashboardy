<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import TransitPlaceField from '@/components/TransitPlaceField.vue';
import type { TransitSettings } from '@/types';

const props = defineProps<{
    settings: TransitSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: TransitSettings];
}>();

const place = ref(props.settings.place);
const destination = ref(props.settings.destination);
</script>

<template>
    <div class="dialog__form">
        <TransitPlaceField
            v-model="place"
            :label="$t('widgets.transit.from')"
        />
        <TransitPlaceField
            v-model="destination"
            :label="$t('widgets.transit.destination')"
        />

        <div class="dialog__actions">
            <BaseButton
                :loading="isSaving"
                :disabled="isSaving || !place"
                @click="emit('save', { place, destination })"
            >
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </div>
</template>
