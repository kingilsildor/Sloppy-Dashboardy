<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Bell, BellOff } from '@lucide/vue';
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';
import IconButton from '@/components/IconButton.vue';
import { useWeekdayNames, weekdays } from '@/composables/useWeekdayNames';
import { update } from '@/routes/alarms';
import type { Alarm } from '@/types';

const props = defineProps<{
    alarm: Alarm;
}>();

const emit = defineEmits<{
    edit: [];
}>();

const { t } = useI18n();
const weekdayNames = useWeekdayNames();

const repetition = computed(() => {
    const chosen = weekdays.filter((day) => props.alarm.weekdays.includes(day));

    if (chosen.length === 0) {
        return t('alarms.once');
    }

    return chosen.length === weekdays.length
        ? t('alarms.daily')
        : chosen.map((day) => weekdayNames.value[day]).join(', ');
});

const toggle = () =>
    router.patch(
        update.url(props.alarm.id),
        {
            title: props.alarm.title,
            time: props.alarm.time,
            weekdays: props.alarm.weekdays,
            is_enabled: !props.alarm.isEnabled,
        },
        { preserveScroll: true, preserveState: true, showProgress: false },
    );
</script>

<template>
    <div class="alarm-item" :class="{ 'is-disabled': !alarm.isEnabled }">
        <button type="button" class="alarm-item__main" @click="emit('edit')">
            <span class="alarm-item__time">{{ alarm.time }}</span>
            <span class="alarm-item__text">
                <span v-if="alarm.title" class="alarm-item__title">
                    {{ alarm.title }}
                </span>
                <span class="alarm-item__repetition">{{ repetition }}</span>
            </span>
        </button>
        <IconButton
            :label="
                $t(alarm.isEnabled ? 'alarms.turnOff' : 'alarms.turnOn', {
                    time: alarm.time,
                })
            "
            @click="toggle"
        >
            <Bell v-if="alarm.isEnabled" :size="20" />
            <BellOff v-else :size="20" />
        </IconButton>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.alarm-item {
    display: flex;
    align-items: center;
    gap: 4px;

    &__main {
        display: flex;
        flex-grow: 1;
        align-items: center;
        gap: 16px;
        min-width: 0;
        min-height: 60px;
        padding: 4px 8px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        text-align: left;
        cursor: pointer;

        @include mixins.focus-ring;

        @include mixins.hover {
            background: var(--color-background);
        }

        &:active {
            background: var(--color-border);
        }
    }

    &__time {
        font-size: var(--text-xl);
        font-weight: 600;
        font-variant-numeric: tabular-nums;

        .is-disabled & {
            color: var(--color-text-muted);
        }
    }

    &__text {
        min-width: 0;
    }

    &__title,
    &__repetition {
        display: block;
        overflow: hidden;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__repetition {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
