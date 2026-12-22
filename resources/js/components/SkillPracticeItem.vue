<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Undo2 } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';
import { useDurationLabel } from '@/composables/useDurationLabel';
import { destroy } from '@/routes/skills/practices';
import type { SkillPractice } from '@/types';

const props = defineProps<{
    practice: SkillPractice;
}>();

const dateLocale = useDateLocale();
const getDurationLabel = useDurationLabel();
const isUndoing = ref(false);

const practicedAt = computed(() =>
    new Date(props.practice.practicedAt).toLocaleString(dateLocale.value, {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    }),
);

const undo = () =>
    router.delete(destroy.url(props.practice.id), {
        preserveScroll: true,
        preserveState: true,
        onStart: () => (isUndoing.value = true),
        onFinish: () => (isUndoing.value = false),
    });
</script>

<template>
    <div class="skill-practice-item">
        <div class="skill-practice-item__text">
            <p class="skill-practice-item__title">
                {{ getDurationLabel(practice.minutes) }} · {{ practice.skill }}
            </p>
            <p class="skill-practice-item__details">
                {{ practice.performer }} · {{ practicedAt }}
            </p>
        </div>

        <button
            type="button"
            class="skill-practice-item__undo"
            :disabled="isUndoing"
            :aria-label="$t('skills.undoPractice', { skill: practice.skill })"
            @click="undo"
        >
            <Undo2 :size="20" aria-hidden="true" />
            {{ $t('skills.undo') }}
        </button>
    </div>
</template>

<style lang="scss">
@use 'mixins';

.skill-practice-item {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    height: 50px;

    &__text {
        flex-grow: 1;
        min-width: 0;
        line-height: 1.3;
    }

    &__title,
    &__details {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }

    &__undo {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        gap: 6px;
        height: 45px;
        padding: 0 8px;
        border: 0;
        border-radius: var(--radius-sm);
        background: none;
        color: var(--color-accent);
        font-size: var(--text-sm);
        font-weight: 600;
        cursor: pointer;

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
