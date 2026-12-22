<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { useWeekdayNames, weekdays } from '@/composables/useWeekdayNames';
import { destroy, store, update } from '@/routes/alarms';
import type { Alarm } from '@/types';

const props = defineProps<{
    alarm?: Alarm;
}>();

const emit = defineEmits<{
    saved: [];
}>();

const weekdayNames = useWeekdayNames();
const form = useForm({
    title: props.alarm?.title ?? '',
    time: props.alarm?.time ?? '07:00',
    weekdays: [...(props.alarm?.weekdays ?? [])],
    is_enabled: true,
});

const visitOptions = {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => emit('saved'),
};

const submit = () =>
    props.alarm
        ? form.patch(update.url(props.alarm.id), visitOptions)
        : form.post(store.url(), visitOptions);

const remove = (alarm: Alarm) =>
    router.delete(destroy.url(alarm.id), visitOptions);
</script>

<template>
    <form class="dialog__form" @submit.prevent="submit">
        <TextField
            name="time"
            type="time"
            :label="$t('alarms.time')"
            :value="form.time"
            :error="form.errors.time"
            required
            @input="form.time = $event.target.value"
        />

        <fieldset class="alarm-form__weekdays">
            <legend class="alarm-form__legend">
                {{ $t('alarms.weekdays') }}
            </legend>
            <label
                v-for="weekday in weekdays"
                :key="weekday"
                class="alarm-form__weekday"
            >
                <input
                    v-model="form.weekdays"
                    type="checkbox"
                    :value="weekday"
                    class="visually-hidden"
                />
                {{ weekdayNames[weekday] }}
            </label>
        </fieldset>

        <TextField
            name="title"
            :label="$t('alarms.name')"
            :value="form.title"
            :error="form.errors.title"
            autocomplete="off"
            maxlength="50"
            @input="form.title = $event.target.value"
        />

        <div class="dialog__actions">
            <BaseButton v-if="alarm" variant="secondary" @click="remove(alarm)">
                {{ $t('common.delete') }}
            </BaseButton>
            <BaseButton type="submit" :loading="form.processing">
                {{ $t('common.save') }}
            </BaseButton>
        </div>
    </form>
</template>

<style lang="scss">
.alarm-form {
    &__weekdays {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 4px;
        margin: 0;
        padding: 0;
        border: 0;
    }

    &__legend {
        margin-bottom: 8px;
        padding: 0;
        font-size: var(--text-sm);
        font-weight: 500;
    }

    &__weekday {
        display: grid;
        position: relative;
        place-items: center;
        height: 45px;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        font-size: var(--text-sm);
        cursor: pointer;

        &:active {
            background: var(--color-border);
        }

        &:has(:checked) {
            border-color: var(--color-accent);
            background: var(--color-accent);
            color: var(--color-on-accent);
            font-weight: 600;
        }

        &:has(:focus-visible) {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }
    }
}
</style>
