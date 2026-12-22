<script setup lang="ts">
import { computed, useTemplateRef, watch } from 'vue';
import AgendaItem from '@/components/AgendaItem.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useAgendaLabels } from '@/composables/useAgendaLabels';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index } from '@/routes/calendars';
import { agenda } from '@/routes/widgets';
import type { Agenda, AgendaDay, Widget } from '@/types';

const DAY_HEIGHT = 30;
const EVENT_HEIGHT = 50;
const TWO_COLUMNS_WIDTH = 600;

const props = defineProps<{
    widget: Widget<'agenda'>;
}>();

const { data, hasFailed, start } = usePolledJson<Agenda>(
    agenda.url(props.widget.id),
    60_000,
);

watch(
    () => props.widget.settings.shared,
    () => void start(),
    { immediate: true },
);

const { getDayLabel } = useAgendaLabels();
const list = useTemplateRef('list');
const { width, height } = useElementSize(list);

const columns = computed(() => {
    const result: AgendaDay[][] =
        width.value >= TWO_COLUMNS_WIDTH ? [[], []] : [[]];
    let column = 0;
    let space = height.value;

    for (const day of data.value?.days ?? []) {
        for (const event of day.events) {
            const isNewDay = result[column].at(-1)?.date !== day.date;

            if (space < EVENT_HEIGHT + (isNewDay ? DAY_HEIGHT : 0)) {
                column++;
                space = height.value;

                if (
                    column === result.length ||
                    space < EVENT_HEIGHT + DAY_HEIGHT
                ) {
                    return result;
                }
            }

            const shownDay = result[column].at(-1);

            if (shownDay?.date === day.date) {
                shownDay.events.push(event);
            } else {
                result[column].push({ ...day, events: [event] });
                space -= DAY_HEIGHT;
            }

            space -= EVENT_HEIGHT;
        }
    }

    return result;
});

const countToday = (days: AgendaDay[]) =>
    days
        .filter(({ daysFromToday }) => daysFromToday === 0)
        .reduce((total, { events }) => total + events.length, 0);

const hiddenTodayCount = computed(
    () => countToday(data.value?.days ?? []) - countToday(columns.value.flat()),
);
</script>

<template>
    <div class="agenda-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.agenda.title')"
            :link-text="
                hiddenTodayCount > 0
                    ? $t('widgets.agenda.more', hiddenTodayCount)
                    : $t('widgets.agenda.all')
            "
        />

        <p v-if="hasFailed" class="agenda-widget__message">
            {{ $t('agenda.failed') }}
        </p>

        <p v-else-if="!data" class="agenda-widget__message">
            {{ $t('agenda.loading') }}
        </p>

        <p v-else-if="!data.hasCalendars" class="agenda-widget__message">
            {{ $t('agenda.noCalendars') }}
        </p>

        <template v-else>
            <p v-if="data.unavailable.length > 0" class="agenda-widget__notice">
                {{
                    $t('agenda.unavailable', {
                        calendars: data.unavailable.join(', '),
                    })
                }}
            </p>

            <p v-if="data.days.length === 0" class="agenda-widget__message">
                {{ $t('agenda.empty') }}
            </p>

            <div v-else ref="list" class="agenda-widget__columns">
                <div
                    v-for="(days, column) in columns"
                    :key="column"
                    class="agenda-widget__column"
                >
                    <section v-for="day in days" :key="day.date">
                        <h3 class="agenda-widget__day">
                            {{ getDayLabel(day) }}
                        </h3>
                        <ul class="agenda-widget__events">
                            <li
                                v-for="(event, eventIndex) in day.events"
                                :key="eventIndex"
                                class="agenda-widget__event"
                            >
                                <AgendaItem :event="event" />
                            </li>
                        </ul>
                    </section>
                </div>
            </div>
        </template>
    </div>
</template>

<style lang="scss">
.agenda-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__message {
        margin: auto;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__notice {
        flex-shrink: 0;
        overflow: hidden;
        color: var(--color-danger);
        font-size: var(--text-sm);
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__columns {
        display: grid;
        flex-grow: 1;
        grid-auto-columns: minmax(0, 1fr);
        grid-auto-flow: column;
        gap: 16px;
        min-height: 0;
        padding: 0 8px;
        overflow: hidden;
    }

    &__column {
        min-width: 0;
    }

    &__day {
        height: 30px;
        margin: 0;
        overflow: hidden;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
        font-weight: 600;
        line-height: 30px;
        text-overflow: ellipsis;
        white-space: nowrap;

        &::first-letter {
            text-transform: uppercase;
        }
    }

    &__events {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__event {
        height: 50px;
    }
}
</style>
