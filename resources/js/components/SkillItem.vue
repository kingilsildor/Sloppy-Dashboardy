<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { useDurationLabel } from '@/composables/useDurationLabel';
import type { Skill } from '@/types';

defineProps<{
    skill: Skill;
    withTotal?: boolean;
}>();

const emit = defineEmits<{
    practice: [];
}>();

const getDurationLabel = useDurationLabel();
</script>

<template>
    <button type="button" class="skill-item" @click="emit('practice')">
        <span class="skill-item__level">
            <span class="visually-hidden">{{ $t('skills.level') }}</span>
            {{ skill.level }}
        </span>

        <span class="skill-item__text">
            <span class="skill-item__name">{{ skill.name }}</span>
            <progress
                class="skill-item__progress"
                :value="skill.minutesReached"
                :max="skill.minutesNeeded"
                aria-hidden="true"
            />
            <span class="skill-item__details">
                <span class="skill-item__detail">
                    {{
                        $t('skills.untilNext', {
                            duration: getDurationLabel(
                                skill.minutesNeeded - skill.minutesReached,
                            ),
                            level: skill.level + 1,
                        })
                    }}
                </span>
                <span v-if="withTotal" class="skill-item__detail">
                    {{
                        $t('skills.practiced', {
                            duration: getDurationLabel(skill.minutes),
                        })
                    }}
                </span>
            </span>
        </span>

        <Plus :size="20" class="skill-item__icon" aria-hidden="true" />
    </button>
</template>

<style lang="scss">
@use 'mixins';

.skill-item {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    min-width: 0;
    height: 65px;
    padding: 0 8px;
    border: 0;
    border-radius: var(--radius-sm);
    background: none;
    text-align: left;
    cursor: pointer;

    @include mixins.focus-ring;

    @include mixins.hover {
        background: var(--color-background);
    }

    &:active {
        background: var(--color-border);
    }

    &__level {
        display: grid;
        flex-shrink: 0;
        place-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--color-accent);
        color: var(--color-on-accent);
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__name {
        display: block;
        overflow: hidden;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__progress {
        display: block;
        width: 100%;
        height: 6px;
        margin: 4px 0;
        accent-color: var(--color-accent);
    }

    &__details {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__detail {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__icon {
        flex-shrink: 0;
        color: var(--color-text-muted);

        @container widget (max-width: 250px) {
            display: none;
        }
    }
}
</style>
