<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import type { ClockSettings } from '@/types';

const props = defineProps<{
    settings: ClockSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: ClockSettings];
}>();

const showSeconds = ref(props.settings.showSeconds);
</script>

<template>
    <form class="dialog__form" @submit.prevent="emit('save', { showSeconds })">
        <label class="clock-settings-form__option">
            <input
                v-model="showSeconds"
                type="checkbox"
                class="clock-settings-form__checkbox"
            />
            {{ $t('widgets.clock.showSeconds') }}
        </label>

        <div class="dialog__actions">
            <BaseButton type="submit" :loading="isSaving">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </form>
</template>

<style lang="scss">
.clock-settings-form {
    &__option {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    &__checkbox {
        width: 20px;
        height: 20px;
        margin: 0;
        accent-color: var(--color-accent);
    }
}
</style>
