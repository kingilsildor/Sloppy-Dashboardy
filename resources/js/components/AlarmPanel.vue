<script setup lang="ts">
import { ref } from 'vue';
import AlarmForm from '@/components/AlarmForm.vue';
import AlarmItem from '@/components/AlarmItem.vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import type { Alarm } from '@/types';

defineProps<{
    alarms: Alarm[];
}>();

const isAdding = ref(false);
const editedAlarm = ref<Alarm | null>(null);
</script>

<template>
    <section class="alarm-panel">
        <h2 class="alarm-panel__title">{{ $t('alarms.title') }}</h2>

        <BaseButton variant="secondary" @click="isAdding = true">
            {{ $t('alarms.add') }}
        </BaseButton>

        <p v-if="alarms.length === 0" class="alarm-panel__empty">
            {{ $t('alarms.empty') }}
        </p>

        <ul v-else class="alarm-panel__list">
            <li v-for="alarm in alarms" :key="alarm.id">
                <AlarmItem :alarm="alarm" @edit="editedAlarm = alarm" />
            </li>
        </ul>

        <BaseDialog v-model:open="isAdding" :title="$t('alarms.add')">
            <AlarmForm @saved="isAdding = false" />
        </BaseDialog>

        <BaseDialog
            v-if="editedAlarm"
            :open="true"
            :title="$t('alarms.edit')"
            @update:open="editedAlarm = null"
        >
            <AlarmForm :alarm="editedAlarm" @saved="editedAlarm = null" />
        </BaseDialog>
    </section>
</template>

<style lang="scss">
.alarm-panel {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
    min-width: 0;
    padding: 16px;
    border-radius: var(--radius-md);
    background: var(--color-surface);

    &__title {
        font-size: var(--text-xl);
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
}
</style>
