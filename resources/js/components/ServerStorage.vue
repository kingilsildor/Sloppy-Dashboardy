<script setup lang="ts">
import ServerSection from '@/components/ServerSection.vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { ServerDisk } from '@/types';

const NEARLY_FULL = 0.9;

defineProps<{
    disks: ServerDisk[];
}>();

const locale = useDateLocale();

const formatFree = ({ usedGigabytes, totalGigabytes }: ServerDisk) => {
    const gigabytes = totalGigabytes - usedGigabytes;
    const isLarge = gigabytes >= 1000;

    return new Intl.NumberFormat(locale.value, {
        style: 'unit',
        unit: isLarge ? 'terabyte' : 'gigabyte',
        maximumFractionDigits: 1,
    }).format(isLarge ? gigabytes / 1000 : gigabytes);
};

const isNearlyFull = ({ usedGigabytes, totalGigabytes }: ServerDisk) =>
    usedGigabytes / totalGigabytes >= NEARLY_FULL;
</script>

<template>
    <ServerSection :title="$t('widgets.server.storage')">
        <ul class="server-storage__disks">
            <li
                v-for="disk in disks"
                :key="disk.name"
                class="server-storage__disk"
                :class="{ 'is-nearly-full': isNearlyFull(disk) }"
            >
                <p class="server-storage__label">
                    <span class="server-storage__name">{{ disk.name }}</span>
                    <span class="server-storage__free">
                        {{
                            $t('widgets.server.free', {
                                size: formatFree(disk),
                            })
                        }}
                    </span>
                </p>
                <progress
                    class="server-storage__meter"
                    :value="disk.usedGigabytes"
                    :max="disk.totalGigabytes"
                    :aria-label="disk.name"
                />
            </li>
        </ul>
    </ServerSection>
</template>

<style lang="scss">
.server-storage {
    &__disks {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__disk {
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 45px;
    }

    &__label {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        font-size: var(--text-sm);
        line-height: 1.3;
    }

    &__name {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__free {
        flex-shrink: 0;
        color: var(--color-text-muted);

        .is-nearly-full & {
            color: var(--color-danger);
            font-weight: 600;
        }
    }

    &__meter {
        display: block;
        width: 100%;
        height: 8px;
        margin-top: 4px;
        accent-color: var(--color-accent);

        .is-nearly-full & {
            accent-color: var(--color-danger);
        }
    }
}
</style>
