<script setup lang="ts">
import {
    CalendarCheck,
    Crown,
    Flame,
    Gem,
    Medal,
    Sprout,
    Star,
    Sunrise,
    Zap,
} from '@lucide/vue';
import type { Component } from 'vue';
import { useDateLocale } from '@/composables/useDateLocale';
import type { Achievement, AchievementKey } from '@/types';

defineProps<{
    achievements: Achievement[];
}>();

const icons: Record<AchievementKey, Component> = {
    firstTask: Sprout,
    tenTasks: Star,
    fiftyTasks: Medal,
    twoHundredTasks: Crown,
    hundredPoints: Zap,
    thousandPoints: Gem,
    busyDay: Flame,
    weekStreak: CalendarCheck,
    earlyBird: Sunrise,
};

const dateLocale = useDateLocale();

const formatDate = (moment: string) =>
    new Date(moment).toLocaleDateString(dateLocale.value, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
</script>

<template>
    <ul class="achievement-list">
        <li
            v-for="{ key, reachedAt } in achievements"
            :key="key"
            class="achievement-list__item"
            :class="{ 'is-reached': reachedAt }"
        >
            <component
                :is="icons[key]"
                :size="25"
                aria-hidden="true"
                class="achievement-list__icon"
            />
            <p class="achievement-list__text">
                <span class="achievement-list__title">
                    {{ $t(`goals.achievements.${key}`) }}
                </span>
                <span class="achievement-list__details">
                    {{
                        reachedAt
                            ? formatDate(reachedAt)
                            : $t('goals.notReached')
                    }}
                </span>
            </p>
        </li>
    </ul>
</template>

<style lang="scss">
.achievement-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(min(100%, 200px), 1fr));
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;

    &__item {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        color: var(--color-text-muted);

        &.is-reached {
            color: var(--color-text);
        }
    }

    &__icon {
        flex-shrink: 0;

        .is-reached > & {
            color: var(--color-accent);
        }
    }

    &__text {
        min-width: 0;
        line-height: 1.3;
    }

    &__title,
    &__details {
        display: block;
    }

    &__title {
        .is-reached & {
            font-weight: 600;
        }
    }

    &__details {
        color: var(--color-text-muted);
        font-size: var(--text-sm);
    }
}
</style>
