<script setup lang="ts">
import { Form, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import ChoiceGroup from '@/components/ChoiceGroup.vue';
import TextField from '@/components/TextField.vue';
import { useProfileName } from '@/composables/useProfileName';
import { destroy, store, update } from '@/routes/calendars';
import type { Calendar, Profile } from '@/types';

const props = defineProps<{
    calendar?: Calendar;
    profiles: Profile[];
}>();

const emit = defineEmits<{
    saved: [];
}>();

const getProfileName = useProfileName();
const visitOptions = { preserveScroll: true, preserveState: true };

const toValue = ({ id }: Profile) => String(id ?? '');
const owner = ref(props.calendar ? toValue(props.calendar.profile) : '');
const owners = computed(() =>
    props.profiles.map((profile) => ({
        value: toValue(profile),
        label: getProfileName(profile),
    })),
);

const remove = (calendar: Calendar) =>
    router.delete(destroy.url(calendar.id), {
        ...visitOptions,
        onSuccess: () => emit('saved'),
    });
</script>

<template>
    <Form
        v-bind="calendar ? update.form(calendar.id) : store.form()"
        v-slot="{ errors, processing }"
        :options="visitOptions"
        class="dialog__form"
        @success="emit('saved')"
    >
        <TextField
            name="name"
            :label="$t('agenda.name')"
            :default-value="calendar?.name"
            :error="errors.name"
            autocomplete="off"
            maxlength="50"
            required
            :focus="!calendar"
        />
        <ChoiceGroup
            v-model="owner"
            name="user_id"
            :legend="$t('profiles.scope')"
            :options="owners"
        />
        <TextField
            name="url"
            :label="$t(calendar ? 'agenda.newUrl' : 'agenda.url')"
            :error="errors.url"
            autocomplete="off"
            autocapitalize="off"
            spellcheck="false"
            inputmode="url"
            maxlength="500"
            :required="!calendar"
        />
        <p class="calendar-form__help">{{ $t('agenda.urlHelp') }}</p>

        <div class="dialog__actions">
            <BaseButton
                v-if="calendar"
                variant="secondary"
                :loading="processing"
                @click="remove(calendar)"
            >
                {{ $t('agenda.disconnect') }}
            </BaseButton>
            <BaseButton type="submit" :loading="processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </Form>
</template>

<style lang="scss">
.calendar-form {
    &__help {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
