<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store } from '@/routes/goals';
import type { Profile } from '@/types';

const props = defineProps<{
    profile: Profile;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const addProfile = (data: Record<string, unknown>) => ({
    ...data,
    user_id: props.profile.id,
});
</script>

<template>
    <Form
        v-bind="store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        :transform="addProfile"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="title"
            :label="$t('goals.form.title')"
            :error="errors.title"
            autocomplete="off"
            maxlength="100"
            required
            focus
        />
        <TextField
            name="target_points"
            type="number"
            :label="$t('goals.form.targetPoints')"
            :error="errors.target_points"
            inputmode="numeric"
            min="1"
            max="100000"
        />

        <div class="dialog__actions">
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>
