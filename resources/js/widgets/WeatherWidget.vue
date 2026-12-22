<script setup lang="ts">
import { computed, watch } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { usePolledJson } from '@/composables/usePolledJson';
import { weather } from '@/routes/widgets';
import type { Forecast, Widget } from '@/types';
import { getWeatherCondition } from '@/widgets/weatherConditions';

const props = defineProps<{
    widget: Widget<'weather'>;
}>();

const emit = defineEmits<{
    configure: [];
}>();

const dateLocale = useDateLocale();
const {
    data: forecast,
    hasFailed,
    start,
} = usePolledJson<Forecast>(weather.url(props.widget.id), 15 * 60_000);

watch(
    () => {
        const location = props.widget.settings.location;

        return location && `${location.latitude},${location.longitude}`;
    },
    (coordinates) => {
        if (coordinates) {
            void start();
        }
    },
    { immediate: true },
);

const placeName = computed(
    () => props.widget.settings.location?.name.split(',')[0],
);

const current = computed(
    () =>
        forecast.value && {
            ...forecast.value.current,
            ...getWeatherCondition(
                forecast.value.current.code,
                forecast.value.current.isDay,
            ),
        },
);

const days = computed(() =>
    (forecast.value?.days ?? []).slice(1).map((day) => ({
        ...day,
        ...getWeatherCondition(day.code),
        name: new Date(`${day.date}T12:00`).toLocaleDateString(
            dateLocale.value,
            { weekday: 'short' },
        ),
    })),
);

const formatTemperature = (temperature: number) =>
    `${Math.round(temperature)}°`;
</script>

<template>
    <div v-if="!widget.settings.location" class="weather-widget__message">
        <p>{{ $t('widgets.weather.noLocation') }}</p>
        <BaseButton variant="secondary" @click="emit('configure')">
            {{ $t('widgets.weather.chooseLocation') }}
        </BaseButton>
    </div>

    <p v-else-if="hasFailed" class="weather-widget__message">
        {{ $t('widgets.weather.failed') }}
    </p>

    <p v-else-if="!current" class="weather-widget__message">
        {{ $t('widgets.weather.loading') }}
    </p>

    <div v-else class="weather-widget">
        <div class="weather-widget__current">
            <component
                :is="current.icon"
                class="weather-widget__icon"
                aria-hidden="true"
            />
            <p class="weather-widget__temperature">
                {{ formatTemperature(current.temperature) }}
            </p>
            <div class="weather-widget__summary">
                <p class="weather-widget__place">{{ placeName }}</p>
                <p>{{ $t(current.label) }}</p>
                <p class="weather-widget__details">
                    {{
                        $t('widgets.weather.details', {
                            feelsLike: formatTemperature(current.feelsLike),
                            windSpeed: Math.round(current.windSpeed),
                        })
                    }}
                </p>
            </div>
        </div>

        <ul class="weather-widget__days">
            <li v-for="day in days" :key="day.date" class="weather-widget__day">
                <span class="weather-widget__day-name">{{ day.name }}</span>
                <component
                    :is="day.icon"
                    :size="24"
                    role="img"
                    :aria-label="$t(day.label)"
                />
                <span>
                    {{ formatTemperature(day.max) }}
                    <span class="weather-widget__minimum">
                        {{ formatTemperature(day.min) }}
                    </span>
                </span>
                <span v-if="day.rainChance !== null">
                    {{
                        $t('widgets.weather.rainChance', {
                            chance: day.rainChance,
                        })
                    }}
                </span>
            </li>
        </ul>

        <a
            class="weather-widget__source"
            href="https://open-meteo.com/"
            target="_blank"
            rel="noopener"
        >
            Open-Meteo
        </a>
    </div>
</template>

<style lang="scss">
.weather-widget {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-evenly;
    gap: 12px;
    height: 100%;

    &__message {
        display: grid;
        align-content: center;
        justify-items: center;
        gap: 12px;
        height: 100%;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__current {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 4px 16px;
    }

    &__icon {
        width: clamp(30px, 12cqw, 70px);
        height: auto;
        color: var(--color-accent);
    }

    &__temperature {
        font-size: clamp(2rem, min(12cqw, 30cqh), 5rem);
        font-weight: 600;
        line-height: 1;
    }

    &__place {
        font-weight: 600;
    }

    &__details {
        display: none;
        color: var(--color-text-muted);
        font-size: var(--text-sm);

        @container widget (min-width: 350px) {
            display: block;
        }
    }

    &__days {
        display: none;
        grid-auto-columns: 1fr;
        grid-auto-flow: column;
        gap: 8px;
        margin: 0;
        padding: 0;
        font-size: var(--text-sm);
        list-style: none;

        @container widget (min-width: 250px) and (min-height: 185px) {
            display: grid;
        }
    }

    &__day {
        display: grid;
        justify-items: center;
        gap: 2px;
    }

    &__day-name {
        font-weight: 600;

        &::first-letter {
            text-transform: uppercase;
        }
    }

    &__minimum {
        color: var(--color-text-muted);
    }

    &__source {
        position: absolute;
        bottom: -14px;
        left: 0;
        color: var(--color-text-muted);
        font-size: 0.625rem;
        text-decoration: none;
    }
}
</style>
