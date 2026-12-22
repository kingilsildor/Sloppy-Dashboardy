<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { getJson } from '@/http';
import { places as placesRoute } from '@/routes/weather';
import type { WeatherLocation, WeatherSettings } from '@/types';

const props = defineProps<{
    settings: WeatherSettings;
    isSaving: boolean;
}>();

const emit = defineEmits<{
    save: [settings: WeatherSettings];
}>();

const currentPlace = props.settings.location?.name.split(',')[0];
const places = ref<WeatherLocation[] | null>(null);
const isSearching = ref(false);
const hasFailed = ref(false);

const search = async (event: Event) => {
    const form = new FormData(event.target as HTMLFormElement);
    (document.activeElement as HTMLElement | null)?.blur();
    isSearching.value = true;
    hasFailed.value = false;

    try {
        places.value = await getJson<WeatherLocation[]>(
            placesRoute.url({ query: { query: String(form.get('query')) } }),
        );
    } catch {
        places.value = null;
        hasFailed.value = true;
    } finally {
        isSearching.value = false;
    }
};
</script>

<template>
    <form class="dialog__form" @submit.prevent="search">
        <TextField
            name="query"
            :default-value="currentPlace"
            :label="$t('widgets.weather.place')"
            :error="hasFailed ? $t('widgets.weather.searchFailed') : undefined"
            autocomplete="off"
            enterkeyhint="search"
            minlength="2"
            maxlength="100"
            required
            focus
        />

        <div class="dialog__actions">
            <BaseButton type="submit" :loading="isSearching">
                {{ $t('widgets.weather.search') }}
            </BaseButton>
        </div>
    </form>

    <div role="status">
        <p v-if="places?.length === 0">
            {{ $t('widgets.weather.noPlaces') }}
        </p>

        <ul v-else-if="places" class="weather-settings-form__places">
            <li
                v-for="place in places"
                :key="`${place.latitude},${place.longitude}`"
            >
                <button
                    type="button"
                    class="weather-settings-form__place"
                    :disabled="isSaving"
                    @click="emit('save', { location: place })"
                >
                    {{ place.name }}
                </button>
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.weather-settings-form {
    &__places {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__place {
        width: 100%;
        min-height: 45px;
        padding: 8px 12px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        text-align: left;
        cursor: pointer;

        @include mixins.focus-ring;

        &:active {
            background: var(--color-border);
        }

        @include mixins.hover {
            background: var(--color-background);
        }
    }
}
</style>
