<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import type { Layout } from 'grid-layout-plus';
import { GridItem, GridLayout } from 'grid-layout-plus';
import { computed, nextTick, ref, useTemplateRef, watch } from 'vue';
import BaseDialog from '@/components/BaseDialog.vue';
import WidgetFrame from '@/components/WidgetFrame.vue';
import { useFittedRowHeight } from '@/composables/useFittedRowHeight';
import { useMediaQuery } from '@/composables/useMediaQuery';
import { destroy, layout as saveLayout, update } from '@/routes/widgets';
import type { Widget, WidgetPosition, WidgetSettings } from '@/types';
import { arrangeAround } from '@/widgets/arrangeAround';
import { widgetRegistry } from '@/widgets/registry';

const STACKED_ROW_HEIGHT = 80;
const GAP = 16;
const BOTTOM_SPACE = 20;
const PAGER_SPACE = 25;

const props = defineProps<{
    widgets: Widget[];
    columns: number;
    rows: number;
    isEditing: boolean;
    isHousehold: boolean;
    hasPager: boolean;
    previousScreen: number | null;
    nextScreen: number | null;
}>();

const emit = defineEmits<{
    move: [widget: Widget, screen: number];
}>();

const grid = useTemplateRef('grid');
const rowHeight = useFittedRowHeight(grid, props.rows, GAP, () =>
    props.hasPager ? PAGER_SPACE : BOTTOM_SPACE,
);
const isWide = useMediaQuery('(min-width: 700px)');
const visitOptions = { preserveScroll: true, preserveState: true };

const pickPosition = ({ x, y, w, h }: WidgetPosition): WidgetPosition => ({
    x,
    y,
    w,
    h,
});

const toLayout = (): Layout =>
    props.widgets.map((widget) => ({ i: widget.id, ...pickPosition(widget) }));

const layout = ref<Layout>(toLayout());

watch(
    () => props.widgets,
    async (widgets, previousWidgets) => {
        const currentItems = new Map(
            layout.value.map((item) => [item.i, item]),
        );

        layout.value = toLayout().map(
            (item) => currentItems.get(item.i) ?? item,
        );

        const addedWidget = widgets.find(
            ({ id }) => !previousWidgets.some((widget) => widget.id === id),
        );

        if (addedWidget) {
            await nextTick();
            document
                .getElementById(`widget-${addedWidget.id}`)
                ?.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    },
);

const placedWidgets = computed(() =>
    layout.value.flatMap((item) => {
        const widget = props.widgets.find(({ id }) => id === item.i);

        return widget ? [{ item, widget }] : [];
    }),
);

const stackedWidgets = computed(() =>
    props.widgets.toSorted((a, b) => a.y - b.y || a.x - b.x),
);

const stackedHeight = (rows: number) =>
    `${rows * STACKED_ROW_HEIGHT + (rows - 1) * GAP}px`;

const isMoved = (item: Layout[number]) => {
    const widget = props.widgets.find(({ id }) => id === item.i);

    return (
        widget !== undefined &&
        (widget.x !== item.x ||
            widget.y !== item.y ||
            widget.w !== item.w ||
            widget.h !== item.h)
    );
};

const bottomOf = (items: Layout) => Math.max(...items.map(({ y, h }) => y + h));

let dropped: Partial<WidgetPosition> & { i: number | string } = { i: '' };

const rearrange = (items: Layout): Layout | null => {
    const item = items.find(({ i }) => i === dropped.i);
    const position = dropped;
    dropped = { i: '' };

    const saved = toLayout();
    const rows = Math.max(props.rows, bottomOf(saved));

    if (!item || (bottomOf(items) <= rows && items.some(isMoved))) {
        return null;
    }

    return (
        arrangeAround({ ...item, ...position }, saved, props.columns, rows) ??
        saved
    );
};

const persistLayout = (items: Layout) => {
    const rearranged = rearrange(items);

    if (rearranged) {
        layout.value = rearranged;

        return;
    }

    if (!props.isEditing || !items.some(isMoved)) {
        return;
    }

    router.put(
        saveLayout.url(),
        {
            widgets: items.map((item) => ({
                id: Number(item.i),
                ...pickPosition(item),
            })),
        },
        {
            ...visitOptions,
            showProgress: false,
            onError: () => (layout.value = toLayout()),
        },
    );
};

const removeWidget = (widget: Widget) =>
    router.delete(destroy.url(widget.id), visitOptions);

const moveWidget = (widget: Widget, screen: number | null) => {
    if (screen !== null) {
        emit('move', widget, screen);
    }
};

const configuredId = ref<number | null>(null);
const configuredWidget = computed(() =>
    props.widgets.find(({ id }) => id === configuredId.value),
);
const isSaving = ref(false);

const saveSettings = (settings: WidgetSettings[Widget['type']]) => {
    if (configuredId.value === null) {
        return;
    }

    router.patch(
        update.url(configuredId.value),
        { settings },
        {
            ...visitOptions,
            onStart: () => (isSaving.value = true),
            onSuccess: () => (configuredId.value = null),
            onFinish: () => (isSaving.value = false),
        },
    );
};
</script>

<template>
    <div ref="grid" class="widget-grid">
        <GridLayout
            v-if="isWide"
            v-model:layout="layout"
            class="widget-grid__layout"
            :col-num="columns"
            :row-height="rowHeight"
            :margin="[GAP, GAP]"
            :is-draggable="isEditing"
            :is-resizable="isEditing"
            @layout-updated="persistLayout"
        >
            <GridItem
                v-for="{ item, widget } in placedWidgets"
                :id="`widget-${widget.id}`"
                :key="item.i"
                :i="item.i"
                :x="item.x"
                :y="item.y"
                :w="item.w"
                :h="item.h"
                :min-w="widget.minW"
                :min-h="widget.minH"
                :max-h="rows"
                class="widget-grid__item"
                :class="{ 'is-editing': isEditing }"
                @moved="(i, x, y) => (dropped = { i, x, y })"
                @resized="(i) => (dropped = { i })"
            >
                <WidgetFrame
                    :widget="widget"
                    :is-editing="isEditing"
                    :is-household="isHousehold"
                    :can-move-back="previousScreen !== null"
                    :can-move-forward="nextScreen !== null"
                    @move-back="moveWidget(widget, previousScreen)"
                    @move-forward="moveWidget(widget, nextScreen)"
                    @configure="configuredId = widget.id"
                    @remove="removeWidget(widget)"
                />
            </GridItem>
        </GridLayout>

        <div v-else class="widget-grid__stack">
            <div
                v-for="widget in stackedWidgets"
                :id="`widget-${widget.id}`"
                :key="widget.id"
                :style="{ height: stackedHeight(widget.h) }"
            >
                <WidgetFrame
                    :widget="widget"
                    :is-editing="isEditing"
                    :is-household="isHousehold"
                    :can-move-back="previousScreen !== null"
                    :can-move-forward="nextScreen !== null"
                    @move-back="moveWidget(widget, previousScreen)"
                    @move-forward="moveWidget(widget, nextScreen)"
                    @configure="configuredId = widget.id"
                    @remove="removeWidget(widget)"
                />
            </div>
        </div>

        <BaseDialog
            v-if="configuredWidget"
            :open="true"
            :title="$t(widgetRegistry[configuredWidget.type].title)"
            @update:open="configuredId = null"
        >
            <component
                :is="widgetRegistry[configuredWidget.type].settingsForm"
                :settings="configuredWidget.settings"
                :is-saving="isSaving"
                @save="saveSettings"
            />
        </BaseDialog>
    </div>
</template>

<style lang="scss">
.widget-grid {
    display: flow-root;

    & > &__layout {
        --vgl-placeholder-bg: var(--color-accent);
        --vgl-resizer-size: 45px;
        --vgl-resizer-border-color: var(--color-accent);
        --vgl-resizer-border-width: 3px;

        margin: -16px;
    }

    & &__item:not(.is-editing) {
        transition: none;
    }

    &__item.is-editing {
        touch-action: none;
    }

    &__stack {
        display: grid;
        gap: 16px;
    }
}
</style>
