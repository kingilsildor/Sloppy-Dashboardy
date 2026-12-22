<script setup lang="ts">
import { computed } from 'vue';
import ServerSection from '@/components/ServerSection.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { ServerCost } from '@/types';

const props = defineProps<{
    costs: ServerCost[];
}>();

const locale = useDateLocale();

const total = computed(() =>
    props.costs.reduce((sum, { cents }) => sum + cents, 0),
);

const formatEuros = (cents: number) =>
    (cents / 100).toLocaleString(locale.value, {
        style: 'currency',
        currency: 'EUR',
    });
</script>

<template>
    <ServerSection :title="$t('widgets.server.costs')">
        <p class="server-costs__total">{{ formatEuros(total) }}</p>
        <ul class="server-costs__list">
            <li v-for="cost in costs" :key="cost.key" class="server-costs__row">
                <span class="server-costs__label">
                    {{ $t(`widgets.server.costKinds.${cost.key}`) }}
                </span>
                <span>{{ formatEuros(cost.cents) }}</span>
            </li>
        </ul>
    </ServerSection>
</template>

<style lang="scss">
.server-costs {
    &__total {
        color: var(--color-accent);
        font-size: var(--text-xl);
        font-variant-numeric: tabular-nums;
        font-weight: 600;
        line-height: 1.3;
    }

    &__list {
        margin: 0;
        padding: 0;
        font-size: var(--text-sm);
        font-variant-numeric: tabular-nums;
        list-style: none;
    }

    &__row {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 25px;
    }

    &__label {
        flex-grow: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>
