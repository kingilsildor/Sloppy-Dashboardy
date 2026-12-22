<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Pencil } from '@lucide/vue';
import { ref } from 'vue';
import AgendaItem from '@/components/AgendaItem.vue';
import BaseButton from '@/components/BaseButton.vue';
import BaseDialog from '@/components/BaseDialog.vue';
import CalendarForm from '@/components/CalendarForm.vue';
import IconButton from '@/components/IconButton.vue';
import { useAgendaLabels } from '@/composables/useAgendaLabels';
import { usePolledJson } from '@/composables/usePolledJson';
import { useProfileName } from '@/composables/useProfileName';
import { events } from '@/routes/calendars';
import type { Agenda, Calendar, Profile } from '@/types';

defineProps<{
    calendars: Calendar[];
    profiles: Profile[];
}>();

const { data, hasFailed, start } = usePolledJson<Agenda>(events.url(), 60_000);

void start();

const { getDayLabel } = useAgendaLabels();
const getProfileName = useProfileName();
const isAdding = ref(false);
const editedCalendar = ref<Calendar | null>(null);

const refresh = () => {
    isAdding.value = false;
    editedCalendar.value = null;
    void start();
};
</script>

<template>
    <Head :title="$t('agenda.title')" />

    <div class="calendars-page">
        <Teleport to="#app-header-actions" defer>
            <BaseButton @click="isAdding = true">
                {{ $t('agenda.connect') }}
            </BaseButton>
        </Teleport>

        <section class="calendars-page__panel">
            <h1>{{ $t('agenda.title') }}</h1>

            <p
                v-if="data && data.unavailable.length > 0"
                role="status"
                class="calendars-page__notice"
            >
                {{
                    $t('agenda.unavailable', {
                        calendars: data.unavailable.join(', '),
                    })
                }}
            </p>

            <p v-if="hasFailed" class="calendars-page__message">
                {{ $t('agenda.failed') }}
            </p>
            <p v-else-if="!data" class="calendars-page__message">
                {{ $t('agenda.loading') }}
            </p>
            <p v-else-if="!data.hasCalendars" class="calendars-page__message">
                {{ $t('agenda.noCalendars') }}
            </p>
            <p
                v-else-if="data.days.length === 0"
                class="calendars-page__message"
            >
                {{ $t('agenda.empty') }}
            </p>

            <div v-else class="calendars-page__days">
                <section v-for="day in data.days" :key="day.date">
                    <h2 class="calendars-page__day">{{ getDayLabel(day) }}</h2>
                    <ul class="calendars-page__events">
                        <li
                            v-for="(event, eventIndex) in day.events"
                            :key="eventIndex"
                        >
                            <AgendaItem :event="event" wrapping />
                        </li>
                    </ul>
                </section>
            </div>
        </section>

        <section v-if="calendars.length > 0" class="calendars-page__panel">
            <h2>{{ $t('agenda.calendars') }}</h2>
            <ul class="calendars-page__calendars">
                <li
                    v-for="calendar in calendars"
                    :key="calendar.id"
                    class="calendars-page__calendar"
                >
                    <div class="calendars-page__owner">
                        <p class="calendars-page__name">{{ calendar.name }}</p>
                        <p class="calendars-page__message">
                            {{ getProfileName(calendar.profile) }}
                        </p>
                    </div>
                    <IconButton
                        :label="
                            $t('agenda.editCalendar', {
                                calendar: calendar.name,
                            })
                        "
                        @click="editedCalendar = calendar"
                    >
                        <Pencil :size="20" />
                    </IconButton>
                </li>
            </ul>
        </section>

        <BaseDialog v-model:open="isAdding" :title="$t('agenda.connect')" wide>
            <CalendarForm :profiles="profiles" @saved="refresh" />
        </BaseDialog>

        <BaseDialog
            v-if="editedCalendar"
            :open="true"
            :title="$t('agenda.edit')"
            wide
            @update:open="editedCalendar = null"
        >
            <CalendarForm
                :calendar="editedCalendar"
                :profiles="profiles"
                @saved="refresh"
            />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.calendars-page {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    align-items: start;
    gap: 16px;

    @media (min-width: 900px) {
        grid-template-columns: minmax(0, 1fr) 250px;

        &:not(:has(.calendars-page__calendars)) {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    &__panel {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 12px;
        min-width: 0;
        padding: 16px;
        border-radius: var(--radius-md);
        background: var(--color-surface);
    }

    &__message {
        color: var(--color-text-muted);
    }

    &__notice {
        color: var(--color-danger);
    }

    &__days {
        columns: 300px;
        column-gap: 20px;

        > section {
            margin-bottom: 16px;
            break-inside: avoid;
        }
    }

    &__day {
        margin-bottom: 8px;
        font-size: var(--text-md);

        &::first-letter {
            text-transform: uppercase;
        }
    }

    &__events,
    &__calendars {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__calendar {
        display: flex;
        align-items: center;
        gap: 4px;
        min-width: 0;
    }

    &__owner {
        flex-grow: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    &__name {
        font-weight: 600;
    }
}
</style>
