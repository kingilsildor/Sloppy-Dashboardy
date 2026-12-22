<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { computed, ref, useTemplateRef } from 'vue';
import BaseDialog from '@/components/BaseDialog.vue';
import IconButton from '@/components/IconButton.vue';
import TimerForm from '@/components/TimerForm.vue';
import TimerItem from '@/components/TimerItem.vue';
import TimerPresets from '@/components/TimerPresets.vue';
import WidgetHeader from '@/components/WidgetHeader.vue';
import { useElementSize } from '@/composables/useElementSize';
import { useRunningTimers } from '@/composables/useRunningTimers';
import { index } from '@/routes/timers';

const ITEM_HEIGHT = 50;

const timers = useRunningTimers();
const list = useTemplateRef('list');
const { height } = useElementSize(list);
const isAdding = ref(false);

const visibleTimers = computed(() =>
    timers.value.slice(0, Math.floor(height.value / ITEM_HEIGHT)),
);
const hiddenCount = computed(
    () => timers.value.length - visibleTimers.value.length,
);
</script>

<template>
    <div class="timers-widget">
        <WidgetHeader
            :href="index.url()"
            :title="$t('widgets.timers.title')"
            :link-text="
                hiddenCount > 0
                    ? $t('widgets.timers.more', hiddenCount)
                    : $t('widgets.timers.all')
            "
        >
            <IconButton :label="$t('timers.add')" @click="isAdding = true">
                <Plus :size="20" />
            </IconButton>
        </WidgetHeader>

        <ul ref="list" class="timers-widget__list">
            <li v-if="timers.length === 0" class="timers-widget__empty">
                {{ $t('timers.empty') }}
            </li>
            <li v-for="timer in visibleTimers" :key="timer.reminder.id">
                <TimerItem :timer="timer" />
            </li>
        </ul>

        <TimerPresets />

        <BaseDialog v-model:open="isAdding" :title="$t('timers.add')">
            <TimerForm focus @saved="isAdding = false" />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.timers-widget {
    display: flex;
    flex-direction: column;
    height: 100%;

    .widget-frame.is-editing & {
        pointer-events: none;
    }

    &__list {
        flex-grow: 1;
        min-height: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    &__empty {
        padding: 8px;
        color: var(--color-text-muted);
    }
}
</style>
