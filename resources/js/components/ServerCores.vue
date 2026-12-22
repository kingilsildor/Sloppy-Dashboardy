<script setup lang="ts">
import { computed } from 'vue';
import ServerSection from '@/components/ServerSection.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { ServerCores } from '@/types';

const props = defineProps<{
    cores: ServerCores;
}>();

const locale = useDateLocale();

const formatCores = (cores: number) =>
    cores.toLocaleString(locale.value, { maximumFractionDigits: 1 });

const shares = computed(() => [
    {
        key: 'simulations',
        cores: props.cores.simulations,
    },
    {
        key: 'other',
        cores: props.cores.used - props.cores.simulations,
    },
    {
        key: 'idle',
        cores: props.cores.total - props.cores.used,
    },
]);
</script>

<template>
    <ServerSection :title="$t('widgets.server.cores')">
        <p class="server-cores__used">
            {{
                $t('widgets.server.coresUsed', {
                    used: formatCores(cores.used),
                    total: cores.total,
                })
            }}
        </p>
        <div class="server-cores__meter" aria-hidden="true">
            <span
                v-for="{ key, cores: share } in shares"
                :key="key"
                class="server-cores__share"
                :class="`server-cores__share--${key}`"
                :style="{ flexGrow: share }"
            />
        </div>
        <ul class="server-cores__legend">
            <li
                v-for="{ key, cores: share } in shares"
                :key="key"
                class="server-cores__entry"
            >
                <span
                    class="server-cores__swatch"
                    :class="`server-cores__share--${key}`"
                    aria-hidden="true"
                />
                <span class="server-cores__label">
                    {{ $t(`widgets.server.coreShares.${key}`) }}
                </span>
                <span>{{ formatCores(share) }}</span>
            </li>
        </ul>
    </ServerSection>
</template>

<style lang="scss">
.server-cores {
    &__used {
        font-weight: 600;
        line-height: 1.5;
    }

    &__meter {
        display: flex;
        gap: 2px;
        height: 12px;
        margin: 4px 0 8px;
        overflow: hidden;
        border-radius: var(--radius-sm);
    }

    &__share {
        flex-basis: 0;

        &--simulations {
            background: var(--color-accent);
        }

        &--other {
            background: var(--color-text-muted);
        }

        &--idle {
            background: var(--color-border);
        }
    }

    &__legend {
        margin: 0;
        padding: 0;
        font-size: var(--text-sm);
        font-variant-numeric: tabular-nums;
        list-style: none;
    }

    &__entry {
        display: flex;
        align-items: center;
        gap: 8px;
        height: 25px;
    }

    &__swatch {
        flex-shrink: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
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
