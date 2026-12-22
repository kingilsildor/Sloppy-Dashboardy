<script setup lang="ts">
import { Head, usePoll } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import IconButton from '@/components/IconButton.vue';
import PlantForm from '@/components/PlantForm.vue';
import PlantItem from '@/components/PlantItem.vue';
import type { Plant } from '@/types';

defineProps<{
    plants: Plant[];
    today: string;
}>();

const isAdding = ref(false);
const editedPlant = ref<Plant | null>(null);

usePoll(60_000);
</script>

<template>
    <Head :title="$t('plants.title')" />

    <div class="plants-page">
        <Teleport to="#app-header-actions" defer>
            <BaseButton @click="isAdding = true">
                {{ $t('plants.add') }}
            </BaseButton>
        </Teleport>

        <h1>{{ $t('plants.title') }}</h1>

        <p class="plants-page__intro">
            {{ $t(plants.length === 0 ? 'plants.empty' : 'plants.intro') }}
        </p>

        <ul class="plants-page__list">
            <li
                v-for="plant in plants"
                :key="plant.id"
                class="plants-page__row"
            >
                <PlantItem :plant="plant" />
                <IconButton
                    :label="$t('plants.editPlant', { plant: plant.name })"
                    @click="editedPlant = plant"
                >
                    <Pencil :size="20" />
                </IconButton>
            </li>
        </ul>

        <BaseDialog v-model:open="isAdding" :title="$t('plants.add')">
            <PlantForm :today="today" @saved="isAdding = false" />
        </BaseDialog>

        <BaseDialog
            v-if="editedPlant"
            :open="true"
            :title="$t('plants.edit')"
            @update:open="editedPlant = null"
        >
            <PlantForm
                :plant="editedPlant"
                :today="today"
                @saved="editedPlant = null"
            />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.plants-page {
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
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 400px), 1fr));
        gap: 4px 20px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__row {
        display: flex;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }
}
</style>
