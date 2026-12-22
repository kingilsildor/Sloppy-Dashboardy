<script setup lang="ts">
import type { LucideIcon } from '@lucide/vue';
import { Leaf, Milk, Newspaper, Trash2, TreePine } from '@lucide/vue';
import { useAgendaLabels } from '@/composables/useAgendaLabels';
import type { WasteDay } from '@/types';

defineProps<{
    day: WasteDay;
}>();

const icons: Record<string, LucideIcon> = {
    gft: Leaf,
    papier: Newspaper,
    pmd: Milk,
    kerstbomen: TreePine,
};

const { getDayLabel } = useAgendaLabels();
</script>

<template>
    <div class="waste-item" :class="{ 'is-soon': day.daysFromToday < 2 }">
        <span class="waste-item__icon">
            <component
                :is="icons[day.types[0].type] ?? Trash2"
                :size="20"
                aria-hidden="true"
            />
        </span>
        <div class="waste-item__text">
            <p class="waste-item__types">
                {{ day.types.map(({ name }) => name).join(', ') }}
            </p>
            <p class="waste-item__day">{{ getDayLabel(day) }}</p>
        </div>
    </div>
</template>

<style lang="scss">
.waste-item {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    height: 50px;

    &__icon {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--color-background);
        color: var(--color-text-muted);

        .waste-item.is-soon > & {
            background: var(--color-accent);
            color: var(--color-on-accent);
        }
    }

    &__text {
        min-width: 0;
    }

    &__types,
    &__day {
        overflow: hidden;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__types {
        font-weight: 600;
    }

    &__day {
        color: var(--color-text-muted);
        font-size: var(--text-sm);

        &::first-letter {
            text-transform: uppercase;
        }
    }
}
</style>
