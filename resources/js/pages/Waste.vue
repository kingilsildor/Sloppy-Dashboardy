<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import WasteAddressForm from '@/components/WasteAddressForm.vue';
import WasteItem from '@/components/WasteItem.vue';
import { usePolledJson } from '@/composables/usePolledJson';
import { collections } from '@/routes/waste';
import type { WasteAddress, WasteCalendar } from '@/types';

defineProps<{
    address: WasteAddress | null;
}>();

const { data, hasFailed, start } = usePolledJson<WasteCalendar>(
    collections.url(),
    60_000,
);

void start();

const isEditing = ref(false);

const refresh = () => {
    isEditing.value = false;
    void start();
};
</script>

<template>
    <Head :title="$t('waste.title')" />

    <div class="waste-page">
        <Teleport to="#app-header-actions" defer>
            <BaseButton @click="isEditing = true">
                {{ $t(address ? 'waste.editAddress' : 'waste.setAddress') }}
            </BaseButton>
        </Teleport>

        <h1>{{ $t('waste.title') }}</h1>

        <p v-if="hasFailed || data?.isUnavailable" class="waste-page__intro">
            {{ $t('waste.failed') }}
        </p>
        <p v-else-if="!data" class="waste-page__intro">
            {{ $t('waste.loading') }}
        </p>
        <template v-else>
            <p class="waste-page__intro">
                {{ $t(data.hasAddress ? 'waste.intro' : 'waste.noAddress') }}
            </p>

            <ul class="waste-page__list">
                <li v-for="day in data.days" :key="day.date">
                    <WasteItem :day="day" />
                </li>
            </ul>
        </template>

        <BaseDialog v-model:open="isEditing" :title="$t('waste.address')">
            <WasteAddressForm :address="address" @saved="refresh" />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.waste-page {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 12px;
    padding: 16px;
    border-radius: var(--radius-md);
    background: var(--color-surface);

    &__intro {
        color: var(--color-text-muted);
    }

    &__list {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 300px), 1fr));
        gap: 8px 20px;
        margin: 0;
        padding: 0;
        list-style: none;
    }
}
</style>
