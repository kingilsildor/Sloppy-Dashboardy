<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { useReminders } from '@/composables/useReminders';
import { store } from '@/routes/timers';

defineProps<{
    focus?: boolean;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const { refresh } = useReminders();

const finish = () => {
    void refresh();
    emit('saved');
};
</script>

<template>
    <Form
        v-bind="store.form()"
        v-slot="{ errors, processing }"
        :options="{ preserveScroll: true, preserveState: true }"
        reset-on-success
        class="timer-form"
        @success="finish"
    >
        <TextField
            name="minutes"
            type="number"
            :label="$t('timers.duration')"
            :error="errors.minutes"
            :focus="focus"
            inputmode="numeric"
            min="1"
            max="1439"
            required
        />
        <TextField
            name="title"
            :label="$t('timers.name')"
            :error="errors.title"
            autocomplete="off"
            maxlength="50"
        />
        <BaseButton
            type="submit"
            class="timer-form__submit"
            :loading="processing"
        >
            {{ $t('timers.start') }}
        </BaseButton>
    </Form>
</template>

<style lang="scss">
.timer-form {
    display: grid;
    grid-template-columns: 110px minmax(0, 1fr);
    align-items: start;
    gap: 12px;

    &__submit {
        grid-column: 1 / -1;
    }
}
</style>
