<script setup lang="ts">
import { Settings, X } from '@lucide/vue';
import { computed } from 'vue';
import type { Widget } from '@/types';
import { widgetRegistry } from '@/widgets/registry';

const props = defineProps<{
    widget: Widget;
    isEditing: boolean;
    isHousehold: boolean;
}>();

const emit = defineEmits<{
    configure: [];
    remove: [];
}>();

const canBeConfigured = computed(() => {
    const { settingsForm, onlyChoosesProfile } =
        widgetRegistry[props.widget.type];

    return Boolean(settingsForm) && !(props.isHousehold && onlyChoosesProfile);
});
</script>

<template>
    <section
        class="widget-frame"
        :class="{ 'is-editing': isEditing }"
        :aria-label="$t(widgetRegistry[widget.type].title)"
    >
        <div class="widget-frame__content">
            <component
                :is="widgetRegistry[widget.type].component"
                :widget="widget"
                @configure="emit('configure')"
            />
        </div>

        <div v-if="isEditing" class="widget-frame__actions">
            <button
                v-if="canBeConfigured"
                type="button"
                class="widget-frame__action"
                :aria-label="
                    $t('dashboard.configure', {
                        widget: $t(widgetRegistry[widget.type].title),
                    })
                "
                @click="emit('configure')"
            >
                <Settings :size="20" />
            </button>
            <button
                type="button"
                class="widget-frame__action"
                :aria-label="
                    $t('dashboard.remove', {
                        widget: $t(widgetRegistry[widget.type].title),
                    })
                "
                @click="emit('remove')"
            >
                <X :size="20" />
            </button>
        </div>
    </section>
</template>

<style lang="scss">
@use 'mixins';

.widget-frame {
    position: relative;
    height: 100%;
    padding: 16px;
    border-radius: var(--radius-md);
    background: var(--color-surface);

    &.is-editing {
        outline: 1px dashed var(--color-accent);
        cursor: grab;
        user-select: none;
    }

    &__content {
        height: 100%;
        container: widget / size;
    }

    &__actions {
        position: absolute;
        top: 8px;
        right: 8px;
        display: flex;
        gap: 4px;
    }

    &__action {
        display: grid;
        place-items: center;
        width: 45px;
        height: 45px;
        padding: 0;
        border: 1px solid var(--color-border);
        border-radius: var(--radius-sm);
        background: var(--color-surface);
        cursor: pointer;

        @include mixins.focus-ring;

        &:active {
            background: var(--color-border);
        }

        @include mixins.hover {
            background: var(--color-background);
        }
    }
}
</style>
