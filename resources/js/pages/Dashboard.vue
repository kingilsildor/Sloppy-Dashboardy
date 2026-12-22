<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import {
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuPortal,
    DropdownMenuRoot,
    DropdownMenuTrigger,
} from 'reka-ui';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import ProfileSwitcher from '@/components/ProfileSwitcher.vue';
import ScreenPager from '@/components/ScreenPager.vue';
import WidgetGrid from '@/components/WidgetGrid.vue';
import { useOpenScreen } from '@/composables/useOpenScreen';
import { useSwipe } from '@/composables/useSwipe';
import { move, store } from '@/routes/widgets';
import type { Profile, Widget, WidgetType } from '@/types';
import { widgetRegistry } from '@/widgets/registry';

const props = defineProps<{
    profiles: Profile[];
    activeProfile: Profile;
    widgets: Widget[];
    widgetTypes: WidgetType[];
    columns: number;
    rows: number;
    maxScreens: number;
}>();

const isEditing = ref(false);
const dashboard = useTemplateRef('dashboard');
const chosenScreen = useOpenScreen(() => props.activeProfile);

const usedScreens = computed(() => [
    ...new Set(props.widgets.map(({ screen }) => screen)),
]);
const openScreen = computed({
    get: () =>
        isEditing.value || usedScreens.value.includes(chosenScreen.value)
            ? chosenScreen.value
            : Math.min(...usedScreens.value, props.maxScreens),
    set: (screen) => (chosenScreen.value = screen),
});
const screens = computed(() =>
    [...new Set([...usedScreens.value, openScreen.value])].toSorted(
        (a, b) => a - b,
    ),
);
const newScreen = computed(() => {
    const screen = Math.max(...screens.value) + 1;

    return isEditing.value && screen < props.maxScreens ? screen : null;
});
const hasPager = computed(() => isEditing.value || screens.value.length > 1);
const visibleWidgets = computed(() =>
    props.widgets.filter(({ screen }) => screen === openScreen.value),
);

const getNeighbour = (step: 1 | -1) =>
    screens.value[screens.value.indexOf(openScreen.value) + step] ?? null;

useSwipe(dashboard, (step) => {
    const screen = getNeighbour(step);

    if (!isEditing.value && screen !== null) {
        openScreen.value = screen;
    }
});

const startEditing = () => {
    chosenScreen.value = props.widgets.length > 0 ? openScreen.value : 0;
    isEditing.value = true;
};

const showNewestWidget = async (previousCount: number) => {
    await nextTick();
    startEditing();

    if (props.widgets.length > previousCount) {
        openScreen.value = props.widgets.reduce((a, b) =>
            a.id > b.id ? a : b,
        ).screen;
    }
};

const moveWidget = ({ id }: Widget, screen: number) =>
    router.put(
        move.url(id),
        { screen },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: async () => {
                await nextTick();
                openScreen.value =
                    props.widgets.find((widget) => widget.id === id)?.screen ??
                    openScreen.value;
            },
        },
    );

const addWidget = (type: WidgetType) => {
    const previousCount = props.widgets.length;

    router.post(
        store.url(),
        {
            type,
            screen: props.widgets.length > 0 ? openScreen.value : 0,
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => void showNewestWidget(previousCount),
        },
    );
};
</script>

<template>
    <Head :title="$t('dashboard.title')" />

    <div
        ref="dashboard"
        class="dashboard"
        :class="{ 'dashboard--with-pager': hasPager && widgets.length > 0 }"
    >
        <h1 class="visually-hidden">{{ $t('dashboard.title') }}</h1>

        <Teleport to="#app-header-profiles" defer>
            <ProfileSwitcher :profiles="profiles" :active="activeProfile" />
        </Teleport>

        <Teleport to="#app-header-actions" defer>
            <DropdownMenuRoot v-if="isEditing || widgets.length === 0">
                <DropdownMenuTrigger as-child>
                    <BaseButton variant="secondary">
                        <span class="dashboard__add">
                            <Plus :size="20" aria-hidden="true" />
                            {{ $t('dashboard.add') }}
                        </span>
                    </BaseButton>
                </DropdownMenuTrigger>

                <DropdownMenuPortal>
                    <DropdownMenuContent
                        class="menu menu--columns"
                        align="end"
                        :side-offset="8"
                    >
                        <DropdownMenuItem
                            v-for="type in widgetTypes"
                            :key="type"
                            class="menu__item"
                            @select="addWidget(type)"
                        >
                            {{ $t(widgetRegistry[type].title) }}
                        </DropdownMenuItem>
                    </DropdownMenuContent>
                </DropdownMenuPortal>
            </DropdownMenuRoot>

            <BaseButton
                v-if="isEditing || widgets.length > 0"
                :variant="isEditing ? 'primary' : 'secondary'"
                @click="isEditing ? (isEditing = false) : startEditing()"
            >
                {{ isEditing ? $t('dashboard.done') : $t('dashboard.edit') }}
            </BaseButton>
        </Teleport>

        <p v-if="widgets.length === 0" class="dashboard__empty">
            {{
                activeProfile.id === null
                    ? $t('dashboard.emptyHousehold')
                    : $t('dashboard.empty')
            }}
        </p>
        <p v-else-if="visibleWidgets.length === 0" class="dashboard__empty">
            {{ $t('dashboard.emptyScreen') }}
        </p>
        <WidgetGrid
            v-else
            :key="openScreen"
            :widgets="visibleWidgets"
            :columns="columns"
            :rows="rows"
            :is-editing="isEditing"
            :is-household="activeProfile.id === null"
            :has-pager="hasPager"
            :previous-screen="getNeighbour(-1)"
            :next-screen="getNeighbour(1) ?? newScreen"
            @move="moveWidget"
        />

        <ScreenPager
            v-if="hasPager && widgets.length > 0"
            v-model="openScreen"
            :screens="screens"
            :new-screen="newScreen"
        />
    </div>
</template>

<style lang="scss">
.dashboard {
    min-height: calc(100dvh - 95px);
    touch-action: pan-y;

    &--with-pager {
        min-height: calc(100dvh - 100px);
    }

    &__add {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    &__empty {
        padding: 40px 24px;
        border: 1px dashed var(--color-border);
        border-radius: var(--radius-md);
        color: var(--color-text-muted);
    }
}
</style>
