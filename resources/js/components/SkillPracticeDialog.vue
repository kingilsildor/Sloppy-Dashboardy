<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import TextField from '@/components/TextField.vue';
import { store } from '@/routes/skills/practices';
import type { HouseholdMember, Skill } from '@/types';

const PRESETS = [15, 30, 45, 60];
const OTHER = 'other';

const props = defineProps<{
    skill: Skill;
    members: HouseholdMember[];
}>();

const emit = defineEmits<{
    close: [];
    practiced: [];
}>();

const { t } = useI18n();

const duration = ref('30');
const performerId = ref('');

const durationOptions = computed(() => [
    ...PRESETS.map((minutes) => ({
        value: String(minutes),
        label: t('skills.minutes', { minutes }),
    })),
    { value: OTHER, label: t('skills.otherDuration') },
]);
const performerOptions = computed(() =>
    props.members.map(({ id, name }) => ({ value: String(id), label: name })),
);

const buildPractice = (data: Record<string, unknown>) => ({
    minutes: duration.value === OTHER ? String(data.minutes) : duration.value,
    ...(props.skill.isShared && { user_id: performerId.value }),
});

const finish = () => {
    emit('practiced');
    emit('close');
};
</script>

<template>
    <BaseDialog
        :open="true"
        :title="$t('skills.practice')"
        :description="skill.name"
        @update:open="emit('close')"
    >
        <Form
            v-bind="store.form(skill.id)"
            v-slot="{ errors, processing }"
            :options="{ preserveScroll: true, preserveState: true }"
            :transform="buildPractice"
            class="dialog__form"
            @success="finish"
        >
            <ChoiceGroup
                v-model="duration"
                name="duration"
                :legend="$t('skills.howLong')"
                :options="durationOptions"
            />
            <TextField
                v-if="duration === OTHER"
                name="minutes"
                type="number"
                :label="$t('skills.minutesField')"
                :error="errors.minutes"
                inputmode="numeric"
                min="1"
                max="1440"
                required
                focus
            />
            <ChoiceGroup
                v-if="skill.isShared"
                v-model="performerId"
                name="user_id"
                :legend="$t('skills.whoPracticed')"
                :options="performerOptions"
                required
            />

            <div class="dialog__actions">
                <BaseButton type="submit" :loading="processing">
                    {{ $t('common.save') }}
                </BaseButton>
            </div>
        </Form>
    </BaseDialog>
</template>
