<script setup lang="ts">
import { Form, router } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { destroy, store, update } from '@/routes/plants';
import type { Plant } from '@/types';

defineProps<{
    plant?: Plant;
    today: string;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const visitOptions = { preserveScroll: true, preserveState: true };

const remove = (plant: Plant) =>
    router.delete(destroy.url(plant.id), {
        ...visitOptions,
        onSuccess: () => emit('saved'),
    });
</script>

<template>
    <Form
        v-bind="plant ? update.form(plant.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="visitOptions"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="name"
            :label="$t('plants.name')"
            :default-value="plant?.name"
            :error="errors.name"
            autocomplete="off"
            maxlength="50"
            required
            :focus="!plant"
        />
        <TextField
            name="interval_days"
            type="number"
            :label="$t('plants.intervalDays')"
            :default-value="String(plant?.intervalDays ?? 7)"
            :error="errors.interval_days"
            inputmode="numeric"
            min="1"
            max="365"
            required
        />
        <TextField
            name="due_on"
            type="date"
            :label="$t('plants.dueOn')"
            :default-value="plant?.dueOn ?? today"
            :error="errors.due_on"
            required
        />

        <div class="dialog__actions">
            <BaseButton
                v-if="plant"
                variant="secondary"
                :loading="processing"
                @click="remove(plant)"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>
