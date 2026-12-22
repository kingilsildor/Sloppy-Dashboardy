<script setup lang="ts">
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import TextField from '@/components/TextField.vue';
import { getJson } from '@/http';
import { places as placesRoute } from '@/routes/transit';
import type { TransitPlace } from '@/types';

defineProps<{
    label: string;
}>();

const place = defineModel<TransitPlace | null>({ required: true });

const results = ref<TransitPlace[] | null>(null);
const isSearching = ref(false);
const hasFailed = ref(false);

const search = async (event: Event) => {
    const form = new FormData(event.target as HTMLFormElement);
    (document.activeElement as HTMLElement | null)?.blur();
    isSearching.value = true;
    hasFailed.value = false;

    try {
        results.value = await getJson<TransitPlace[]>(
            placesRoute.url({ query: { query: String(form.get('query')) } }),
        );
    } catch {
        results.value = null;
        hasFailed.value = true;
    } finally {
        isSearching.value = false;
    }
};

const choose = (result: TransitPlace) => {
    place.value = result;
    results.value = null;
};
</script>

<template>
    <section class="transit-place-field">
        <h3 class="transit-place-field__label">{{ label }}</h3>

        <div v-if="place" class="transit-place-field__row">
            <p class="transit-place-field__name">{{ place.name }}</p>
            <BaseButton variant="secondary" @click="place = null">
                {{ $t('widgets.transit.change') }}
            </BaseButton>
        </div>

        <form v-else class="transit-place-field__row" @submit.prevent="search">
            <TextField
                name="query"
                :label="$t('widgets.transit.searchPlace')"
                :error="
                    hasFailed ? $t('widgets.transit.searchFailed') : undefined
                "
                autocomplete="off"
                enterkeyhint="search"
                minlength="2"
                maxlength="100"
                required
            />
            <BaseButton
                type="submit"
                variant="secondary"
                :loading="isSearching"
            >
                {{ $t('widgets.transit.search') }}
            </BaseButton>
        </form>

        <div role="status">
            <p v-if="results?.length === 0">
                {{ $t('widgets.transit.noPlaces') }}
            </p>
            <ul v-else-if="results" class="transit-place-field__results">
                <li
                    v-for="result in results"
                    :key="`${result.latitude},${result.longitude}`"
                >
                    <button
                        type="button"
                        class="transit-place-field__result"
                        @click="choose(result)"
                    >
                        {{ result.name }}
                    </button>
                </li>
            </ul>
        </div>
    </section>
</template>

<style lang="scss">
@use 'mixins';

.transit-place-field {
    display: grid;
    gap: 8px;

    &__label {
        font-size: var(--text-md);
    }

    &__row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: 12px;
    }

    &__name {
        align-self: center;
        overflow-wrap: anywhere;
    }

    &__results {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__result {
        width: 100%;
        min-height: 45px;
        padding: 8px 12px;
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
}
</style>
