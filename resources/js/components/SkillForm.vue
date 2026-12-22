<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { store, update } from '@/routes/skills';
import type { Profile, Skill } from '@/types';

const props = defineProps<{
    profile: Profile;
    skill?: Skill;
}>();

const emit = defineEmits<{
    saved: [];
    remove: [];
}>();

const addProfile = (data: Record<string, unknown>) => ({
    ...data,
    user_id: props.profile.id,
});
</script>

<template>
    <Form
        v-bind="skill ? update.form(skill.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        :transform="addProfile"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="name"
            :label="$t('skills.name')"
            :default-value="skill?.name"
            :error="errors.name"
            autocomplete="off"
            maxlength="50"
            required
            :focus="!skill"
        />

        <div class="dialog__actions">
            <BaseButton
                v-if="skill"
                variant="secondary"
                :loading="processing"
                @click="emit('remove')"
            >
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>
