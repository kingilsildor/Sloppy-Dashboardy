<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, useTemplateRef } from 'vue';
import RoomMeter from '@/components/RoomMeter.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { usePolledJson } from '@/composables/usePolledJson';
import { index, list as listRooms } from '@/routes/rooms';
import type { Room } from '@/types';

const ITEM_HEIGHT = 50;

const { data, hasFailed, start } = usePolledJson<Room[]>(
    listRooms.url(),
    60_000,
);

void start();

const list = useTemplateRef('list');
const { height } = useElementSize(list);

const visibleRooms = computed(
    () =>
        data.value
            ?.toSorted((a, b) => (b.dirtiness ?? -1) - (a.dirtiness ?? -1))
            .slice(0, Math.floor(height.value / ITEM_HEIGHT)) ?? [],
);
const hiddenCount = computed(
    () => (data.value?.length ?? 0) - visibleRooms.value.length,
);
</script>

<template>
    <div class="rooms-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.rooms.title')"
            :link-text="
                data?.length && hiddenCount > 0
                    ? $t('widgets.rooms.more', hiddenCount)
                    : $t('widgets.rooms.all')
            "
        />

        <p v-if="hasFailed" class="rooms-widget__message">
            {{ $t('widgets.rooms.failed') }}
        </p>

        <p v-else-if="!data" class="rooms-widget__message">
            {{ $t('widgets.rooms.loading') }}
        </p>

        <p v-else-if="data.length === 0" class="rooms-widget__message">
            {{ $t('rooms.empty') }}
        </p>

        <ul v-else ref="list" class="rooms-widget__list">
            <li v-for="room in visibleRooms" :key="room.id">
                <Link
                    :href="index.url({ query: { room: room.id } })"
                    class="rooms-widget__room"
                >
                    <RoomMeter :room="room" />
                </Link>
            </li>
        </ul>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.rooms-widget {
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

    &__list {
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__room {
        display: flex;
        align-items: center;
        height: 50px;
        padding: 0 8px;
        border-radius: var(--radius-sm);
        color: inherit;
        text-decoration: none;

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
