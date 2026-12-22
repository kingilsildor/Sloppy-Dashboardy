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
import { ref } from 'vue';
import BaseButton from '@/components/BaseButton.vue';
import ProfileSwitcher from '@/components/ProfileSwitcher.vue';
import WidgetGrid from '@/components/WidgetGrid.vue';
import { store } from '@/routes/widgets';
import type { Profile, Widget, WidgetType } from '@/types';
import { widgetRegistry } from '@/widgets/registry';

defineProps<{
    profiles: Profile[];
    activeProfile: Profile;
    widgets: Widget[];
    widgetTypes: WidgetType[];
    columns: number;
    rows: number;
}>();

const isEditing = ref(false);

const addWidget = (type: WidgetType) =>
    router.post(
        store.url(),
        { type },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => (isEditing.value = true),
        },
    );
</script>

<template>
    <Head :title="$t('dashboard.title')" />

    <div class="dashboard">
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
                        class="menu"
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
                @click="isEditing = !isEditing"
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
        <WidgetGrid
            v-else
            :widgets="widgets"
            :columns="columns"
            :rows="rows"
            :is-editing="isEditing"
            :is-household="activeProfile.id === null"
        />
    </div>
</template>

<style lang="scss">
.dashboard {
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
