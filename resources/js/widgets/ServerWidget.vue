<script setup lang="ts">
import ExampleBadge from '@/components/ExampleBadge.vue';
import ServerCores from '@/components/ServerCores.vue';
import ServerCosts from '@/components/ServerCosts.vue';
import ServerStorage from '@/components/ServerStorage.vue';
import { usePolledJson } from '@/composables/usePolledJson';
import { stats } from '@/routes/server';
import type { ServerStats } from '@/types';

const { data, hasFailed, start } = usePolledJson<ServerStats>(
    stats.url(),
    60_000,
);

void start();
</script>

<template>
    <div class="server-widget">
        <div class="server-widget__header">
            <h2>{{ $t('widgets.server.title') }}</h2>
            <ExampleBadge v-if="data?.isExample" />
        </div>

        <p v-if="hasFailed" class="server-widget__message">
            {{ $t('widgets.server.failed') }}
        </p>

        <p v-else-if="!data" class="server-widget__message">
            {{ $t('widgets.server.loading') }}
        </p>

        <div v-else class="server-widget__sections">
            <ServerStorage :disks="data.disks" />
            <ServerCores :cores="data.cores" />
            <ServerCosts :costs="data.monthlyCosts" />
        </div>
    </div>
</template>

<style lang="scss">
.server-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__header {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        height: 40px;
    }

    &__message {
        margin: auto;
        color: var(--color-text-muted);
        text-align: center;
    }

    &__sections {
        display: grid;
        flex-grow: 1;
        grid-auto-columns: minmax(0, 1fr);
        grid-auto-flow: column;
        gap: 24px;
        min-height: 0;
    }
}
</style>
