<script setup lang="ts">
import { Bell } from '@lucide/vue';
import { computed } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import { useNow } from '@/composables/useNow';
import { useReminderPolling, useReminders } from '@/composables/useReminders';
import { useRinging } from '@/composables/useRinging';

const MAX_VISIBLE = 3;
const RINGS_FOR = 5 * 60_000;

useReminderPolling();

const { reminders, dismiss, snooze } = useReminders();
const now = useNow();

const dueReminders = computed(() =>
    reminders.value.filter(({ dueAt }) => dueAt <= now.value.getTime()),
);
const visibleReminders = computed(() =>
    dueReminders.value.slice(0, MAX_VISIBLE),
);

useRinging(
    computed(() =>
        dueReminders.value.some(
            ({ rings, dueAt }) =>
                rings && dueAt > now.value.getTime() - RINGS_FOR,
        ),
    ),
);
</script>

<template>
    <Teleport to="body">
        <ul
            v-if="visibleReminders.length > 0"
            class="reminder-bar"
            role="alert"
            @pointerdown.stop
        >
            <li
                v-for="reminder in visibleReminders"
                :key="reminder.id"
                class="reminder-bar__item"
            >
                <Bell
                    :size="25"
                    aria-hidden="true"
                    class="reminder-bar__icon"
                />
                <p class="reminder-bar__text">
                    <span class="reminder-bar__type">
                        {{ $t(`reminders.types.${reminder.type}`) }}
                    </span>
                    <span v-if="reminder.title" class="reminder-bar__title">
                        {{ reminder.title }}
                    </span>
                </p>
                <BaseButton
                    v-if="reminder.snoozeMinutes"
                    variant="secondary"
                    class="reminder-bar__action"
                    @click="snooze(reminder)"
                >
                    {{
                        $t('reminders.snooze', {
                            minutes: reminder.snoozeMinutes,
                        })
                    }}
                </BaseButton>
                <BaseButton
                    class="reminder-bar__action"
                    @click="dismiss(reminder)"
                >
                    {{ $t('reminders.dismiss') }}
                </BaseButton>
            </li>
            <li
                v-if="dueReminders.length > visibleReminders.length"
                class="reminder-bar__more"
            >
                {{
                    $t(
                        'reminders.more',
                        dueReminders.length - visibleReminders.length,
                    )
                }}
            </li>
        </ul>
    </Teleport>
</template>

<style lang="scss">
.reminder-bar {
    position: fixed;
    bottom: 20px;
    left: 50%;
    z-index: 110;
    display: grid;
    gap: 8px;
    width: min(700px, 100% - 40px);
    margin: 0;
    padding: 12px;
    border: 2px solid var(--color-accent);
    border-radius: var(--radius-md);
    background: var(--color-surface);
    box-shadow: 0 10px 30px rgb(0 0 0 / 30%);
    color: var(--color-text);
    list-style: none;
    pointer-events: auto;
    transform: translateX(-50%);

    &__item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    &__icon {
        flex-shrink: 0;
        color: var(--color-accent);
    }

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__type {
        display: block;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__title {
        display: -webkit-box;
        overflow: hidden;
        font-weight: 600;
        overflow-wrap: anywhere;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    &__action {
        flex-shrink: 0;
        white-space: nowrap;
    }

    &__more {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        text-align: center;
    }
}
</style>
